<?php

namespace App\Services;
use App\Repositories\Interfaces\ContactRepositoryInterface;
use Exception;

class ContactService
{
    protected $contactRepository;

    public function __construct(ContactRepositoryInterface $contactRepository)
    {
        $this->contactRepository = $contactRepository;
    }

    public function create(array $data)
    {
        try {
            return $this->contactRepository->create($data);
        } catch (Exception $e) {
            // Log the exception or handle it as needed
            throw new Exception("Failed to create contact: " . $e->getMessage());
        }
    }
}