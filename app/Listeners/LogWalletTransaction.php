<?php

namespace App\Listeners;

use Bavix\Wallet\Internal\Events\TransactionCreatedEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogWalletTransaction
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(TransactionCreatedEvent $event): void
    {
        if (!isset($event->dto) || !isset($event->dto->transaction)) {
            return;
        }

        $transaction = $event->dto->transaction;
        $wallet = $transaction->wallet;
        $action = match ($transaction->type) {
            'deposit' => 'Deposit',
            'withdraw' => 'Withdraw',
            'transfer' => 'Transfer',
            default => 'Transaction',
        };
        activity('wallet')
            ->causedBy($wallet->holder)
            ->performedOn($wallet)
            ->withProperties([
                'transaction_id' => $transaction->id,
                'uuid' => $transaction->uuid,
                'amount' => $transaction->amount,
                'type' => $transaction->type,
                'confirmed' => $transaction->confirmed,
                'meta' => $transaction->meta,
            ])
            ->log("Wallet {$action} of amount {$transaction->amount} with transaction ID {$transaction->id}");
    }
}
