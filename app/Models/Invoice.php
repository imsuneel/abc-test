<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Invoice extends Model
{
    use HasFactory;


    protected $fillable = [
        'contact_id',
        'inv_date',
        'total_amount'
    ];

    public function items()
    {
        return $this->belongsToMany(Item::class, 'invoice_items')
                    ->withPivot('qty', 'price')
                    ->withTimestamps();
    }
}
