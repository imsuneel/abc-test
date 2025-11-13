<?php

namespace App\Repositories\Interfaces;
use App\Models\Item;
use Illuminate\Database\Eloquent\Collection;

interface ItemRepositoryInterface
{
    public function create(array $data);
}