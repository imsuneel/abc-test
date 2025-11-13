<?php

namespace App\Repositories\Eloquent;
use App\Models\Invoice;
use App\Repositories\Interfaces\InvoiceRepositoryInterface;


class InvoiceRepository implements InvoiceRepositoryInterface
{
    public function create(array $data)
    {
        return Invoice::create($data);
    }
}