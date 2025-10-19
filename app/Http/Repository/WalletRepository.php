<?php

namespace App\Http\Repository;
// D:\brant-backend\app\Http\Repository\Contracts\PostRepositoryInterface.php
use App\Http\Repository\Contracts\WalletRepositoryInterface;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;

class WalletRepository implements WalletRepositoryInterface
{


    public function generateRandomCode()
    {
        $letters = 'TRAN';
        $maxAttempts = 10;
        $attempt = 0;

        do {
            $randomLetters = $letters;
            $randomDigits = random_int(100, 999);

            $joined_value = $randomLetters . $randomDigits;

            $exists = Transaction::where('transaction_number', $joined_value)->exists();
            $attempt++;
        } while ($exists && $attempt < $maxAttempts);

        if ($attempt >= $maxAttempts) {
            throw new \Exception("Unable to generate a unique code after $maxAttempts attempts.");
        }

        return $joined_value;
    }

    public function  fundwallet($validated)
    {
        $wallet = Wallet::where('user_id', auth()->id())->first();

        if ($wallet) {
            $total_amount = $wallet->current_amount + intval($validated['amount']);

            DB::connection()->beginTransaction();
            $wallet->update([
                'current_amount' => $total_amount
            ]);

            Transaction::create([
                'sender_user_id' => auth()->id(),
                'receiver_user_id' => auth()->id(),
                'transaction_number' => $this->generateRandomCode(),
                'amount' => $validated['amount'],
                'reason' => 'fundwallet',
            ]);
            DB::commit();
            return response()->json(['word' => 'Your account has successfully been funded.'], 200);
        }
    }

    public function wallettransfer($validated)
    {
        if (auth()->id() == $validated['receiver_id']) {
            return response()->json(['error' => 'you cant transfer money to you own wallet'], 500);
        }

        $sender_wallet = Wallet::where('user_id', auth()->id())->first();
        if ($validated['amount'] > $sender_wallet->current_amount) {
            return response()->json(['error' => 'insufficient funds in account'], 500);
        }

        $wallet = Wallet::where('user_id', $validated['receiver_id'])->first();

        if ($wallet && $sender_wallet) {
            $total_amount = $wallet->current_amount + intval($validated['amount']);
            $sneder_amount_subtracted = $sender_wallet->current_amount - intval($validated['amount']);
            DB::connection()->beginTransaction();
            $wallet->update([
                'current_amount' => $total_amount
            ]);

            $sender_wallet->update([
                'current_amount' => $sneder_amount_subtracted
            ]);

            Transaction::create([
                'sender_user_id' => auth()->id(),
                'receiver_user_id' => $validated['receiver_id'],
                'transaction_number' => $this->generateRandomCode(),
                'amount' => $validated['amount'],
                'reason' => 'wallettransfer',
            ]);
            DB::commit();
            return response()->json(['word' => 'funds has been transferred successfully.'], 200);
        }
    }
}
