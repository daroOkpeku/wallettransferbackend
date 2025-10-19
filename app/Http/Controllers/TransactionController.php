<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;

class TransactionController extends Controller
{

    public function transaction(Request $request)
    {


        $data =  Transaction::with([
            'sender:id,firstname,lastname',
            'receiver:id,firstname,lastname'
        ])->orderBy('id', 'desc')->paginate(10);
        return response()->json(['data' => $data], 200);
    }
}
