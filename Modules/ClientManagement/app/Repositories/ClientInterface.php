<?php

namespace Modules\ClientManagement\app\Repositories;

interface ClientInterface
{
    // Get all clients
    public function getAll();

    // Create a new client
    public function create(array $data);

    // Update an existing client
    public function update(int $id, array $data);

    // Delete a client
    public function delete(int $id);

    // Search client by phone
    public function searchByPhone(string $phone);
}
