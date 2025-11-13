<?php 

namespace App\Repositories\Interfaces;
use App\Models\Invoice;
use Illuminate\Database\Eloquent\Collection;

interface InvoiceRepositoryInterface
{
    public function create(array $data);
}