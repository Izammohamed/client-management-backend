<?php

namespace Modules\ClientManagement\app\Repositories;

use Modules\ClientManagement\app\Models\Client;

class ClientImplementation implements ClientInterface
{
    /**
     * Get all clients
     */
    public function getAll()
    {
        return Client::all();
    }

    /**
     * Create a new client
     */
    public function create(array $data)
    {
        $calculatedData = $this->calculateValues($data);

        return Client::create(array_merge($data, $calculatedData));
    }

    /**
     * Update an existing client
     * Per requirements, edit usually involves Phone, Address, Project Budget.
     */
    public function update(int $id, array $data)
    {
        $client = Client::findOrFail($id);

        if (isset($data['name'])) {
            $client->name = $data['name'];
        }
        if (isset($data['email'])) {
            $client->email = $data['email'];
        }
        if (isset($data['company'])) {
            $client->company = $data['company'];
        }
        if (isset($data['phone'])) {
            $client->phone = $data['phone'];
        }
        if (isset($data['address'])) {
            $client->address = $data['address'];
        }

        // If project budget or employee count changes, recalculate values
        if (isset($data['project_budget']) || isset($data['employee_count'])) {
            if (isset($data['project_budget'])) {
                $client->project_budget = $data['project_budget'];
            }
            if (isset($data['employee_count'])) {
                $client->employee_count = $data['employee_count'];
            }

            // Prepare data for calculation based on current model state
            $calcInput = [
                'project_budget' => $client->project_budget,
                'employee_count' => $client->employee_count,
            ];

            $calculatedData = $this->calculateValues($calcInput);

            $client->service_charge = $calculatedData['service_charge'];
            $client->discount_value = $calculatedData['discount_value'];
            $client->final_project_value = $calculatedData['final_project_value'];
        }

        $client->save();

        return $client;
    }

    /**
     * Delete a client
     */
    public function delete(int $id)
    {
        $client = Client::findOrFail($id);
        return $client->delete();
    }

    /**
     * Search client by phone
     */
    public function searchByPhone(string $phone)
    {
        return Client::where('phone', 'LIKE', "%{$phone}%")->get();
    }

    /**
     * Calculate service charge, discount, and final project value
     */
    private function calculateValues(array $data)
    {
        $projectBudget = isset($data['project_budget']) ? (float)$data['project_budget'] : 0;
        $employeeCount = isset($data['employee_count']) ? (int)$data['employee_count'] : 0;

        // Calculate Service Charge
        $serviceCharge = 0;
        if ($projectBudget >= 1000000) {
            $serviceCharge = $projectBudget * 0.10;
        } elseif ($projectBudget >= 500000 && $projectBudget < 1000000) {
            $serviceCharge = $projectBudget * 0.05;
        } elseif ($projectBudget < 500000 && $projectBudget > 0) {
            $serviceCharge = $projectBudget * 0.02;
        }

        // Calculate Discount Value
        $discountValue = 0;
        if ($employeeCount > 100) {
            $discountValue = $projectBudget * 0.05;
        } elseif ($employeeCount > 0 && $employeeCount <= 100) {
            $discountValue = $projectBudget * 0.02;
        }

        // Final Project Value = Project Budget + Service Charge - Discount
        $finalProjectValue = $projectBudget + $serviceCharge - $discountValue;

        return [
            'service_charge' => $serviceCharge,
            'discount_value' => $discountValue,
            'final_project_value' => $finalProjectValue,
        ];
    }
}
