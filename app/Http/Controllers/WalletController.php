<?php

namespace App\Http\Controllers;

use App\Http\Repository\Contracts\WalletRepositoryInterface;
use App\Http\Requests\FundwalletRequest;
use App\Http\Requests\WalletTransferRequest;
use Illuminate\Http\Request;
use App\Models\User;

class WalletController extends Controller
{
    public $postinterface;
    public function __construct(WalletRepositoryInterface $postinterface)
    {

        $this->postinterface = $postinterface;
    }


    public function fundwallet(FundwalletRequest $request)
    {
        $validated = $request->validated();
        return $this->postinterface->fundwallet($validated);
    }

    public function  wallettransfer(WalletTransferRequest $request)
    {
        $validated = $request->validated();
        return $this->postinterface->wallettransfer($validated);
    }


    public function wallet()
    {
        $user = auth()->user();
        $wallet = $user->wallet_me;

        return response()->json(['data' => $wallet], 200);
    }



    public function fectchuserslist(Request $request)
    {
        $users = User::where('id', '!=', auth()->id())->get();
        return response()->json(['data' => $users], 200);
    }
}
