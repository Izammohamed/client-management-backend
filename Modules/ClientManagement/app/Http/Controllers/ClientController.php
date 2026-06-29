<?php

namespace Modules\ClientManagement\app\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\ClientManagement\app\Repositories\ClientInterface;

class ClientController extends Controller
{
    protected $clientRepository;

    public function __construct(ClientInterface $clientRepository)
    {
        $this->clientRepository = $clientRepository;
    }

    /**
     * View All Clients
     */
    public function index()
    {
        $clients = $this->clientRepository->getAll();
        return response()->json([
            'status' => 'success',
            'data' => $clients
        ]);
    }

    /**
     * Add Client
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|unique:clients,phone|max:20',
            'company' => 'required|string|max:255',
            'address' => 'nullable|string',
            'project_budget' => 'required|numeric|min:0',
        ]);

        // Extract employee count from company (e.g. "ABC (150)")
        $employeeCount = 0;
        if (preg_match('/\((\d+)\)/', $validatedData['company'], $matches)) {
            $employeeCount = (int) $matches[1];
        }
        $validatedData['employee_count'] = $employeeCount;

        $client = $this->clientRepository->create($validatedData);

        return response()->json([
            'status' => 'success',
            'message' => 'Client created successfully',
            'data' => $client
        ], 201);
    }

    /**
     * Edit Client
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20|unique:clients,phone,' . $id . ',client_id',
            'company' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'project_budget' => 'nullable|numeric|min:0',
        ]);

        if (isset($validatedData['company'])) {
            $employeeCount = 0;
            if (preg_match('/\((\d+)\)/', $validatedData['company'], $matches)) {
                $employeeCount = (int) $matches[1];
            }
            $validatedData['employee_count'] = $employeeCount;
        }

        $client = $this->clientRepository->update($id, $validatedData);

        return response()->json([
            'status' => 'success',
            'message' => 'Client updated successfully',
            'data' => $client
        ]);
    }

    /**
     * Delete Client
     */
    public function destroy($id)
    {
        $this->clientRepository->delete($id);

        return response()->json([
            'status' => 'success',
            'message' => 'Client deleted successfully'
        ]);
    }

    /**
     * Search Client by Phone
     */
    public function searchByPhone($phone)
    {
        $clients = $this->clientRepository->searchByPhone($phone);
        
        return response()->json([
            'status' => 'success',
            'data' => $clients
        ]);
    }
}
