<?php

namespace App\Http\Controllers;

use App\Events\InvoiceCreated;
use App\Http\Requests\InvoiceRequest;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(InvoiceRequest $request)
    {
        $invoice = Invoice::create([
            'contact_id' => $request->input('contact_id'),
            'inv_date' => now(),
        ]);
        $totalAmount = 0;
        $invoice->items()->attach(
            collect($request->input('items'))->mapWithKeys(function ($item) use ($request, $invoice, &$totalAmount) {
                $subTotal = $item['qty'] * $item['price'];
                $totalAmount += $subTotal;
                
                return [
                    $item['item_id'] => [
                        'contact_id' => $request->input('contact_id'),
                        'invoice_id' => 'INV-' . $invoice->id,
                        'qty' => $item['qty'],
                        'price' => $item['price'],
                    ],
                ];
            })->toArray()
        );

        $invoice->total_amount = $totalAmount;
        $invoice->save();

        event(new InvoiceCreated($invoice));

        return response()->json(['message' => 'Invoice created successfully', 'invoice_id' => $invoice->id], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Invoice $invoice)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        //
    }
}
