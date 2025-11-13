<?php

namespace App\Repositories\Eloquent;
use App\Models\Item;
use App\Repositories\Interfaces\ItemRepositoryInterface;


class ItemRepository implements ItemRepositoryInterface
{
    public function create(array $data)
    {
        return Item::create($data);
    }
}