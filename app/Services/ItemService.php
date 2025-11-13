<?php

namespace App\Services;
use App\Repositories\Interfaces\ItemRepositoryInterface;
use Exception;

class ItemService
{
    protected $itemRepository;

    public function __construct(ItemRepositoryInterface $itemRepository)
    {
        $this->itemRepository = $itemRepository;
    }

    public function create(array $data)
    {
        try {
            return $this->itemRepository->create($data);
        } catch (Exception $e) {
            // Log the exception or handle it as needed
            throw new Exception("Failed to create item: " . $e->getMessage());
        }
    }
}