<?php

namespace App\Listeners;

use App\Events\InvoiceCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendInvoiceNotification
{
    /**
     * Handle the event.
     */
    public function handle(InvoiceCreated $event): void
    {
        Log::info('Invoice created: ' . $event->invoice->id);
    }
}
