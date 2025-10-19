<?php

namespace App\Http\Controllers;

use App\Http\Repository\Contracts\AuthRepositoryInterface;
use App\Http\Requests\ForgotRequest;
use App\Http\Requests\Loginrequuest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\ResetPasswordRequest;
use Illuminate\Http\Request;
use App\Models\Verification;
use App\Models\Wallet;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Laravel\Passport\Token;

class AuthController extends Controller
{


    public function generateRandomCode()
    {
        $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $maxAttempts = 10;
        $attempt = 0;

        do {
            // Generate 3 random letters
            $randomLetters = $letters[random_int(0, 25)] .
                $letters[random_int(0, 25)] .
                $letters[random_int(0, 25)];

            // Generate 3 random digits
            $randomDigits = random_int(100, 999);

            // Combine them into a 6-character string
            $joined_value = $randomLetters . $randomDigits;

            // Check if the code already exists in the database
            $exists = Wallet::where('account_number', $joined_value)->exists();
            $attempt++;
        } while ($exists && $attempt < $maxAttempts);

        if ($attempt >= $maxAttempts) {
            throw new \Exception("Unable to generate a unique code after $maxAttempts attempts.");
        }

        return $joined_value;
    }

    public $authinterface;
    public function __construct(AuthRepositoryInterface $authinterface)
    {

        $this->authinterface = $authinterface;
    }


    public  function Register(RegisterRequest $request)
    {
        $validated = $request->validated();
        return $this->authinterface->Register($validated);
    }


    public function login(Loginrequuest $request)
    {
        $validated = $request->validated();
        return $this->authinterface->login($validated);
    }

    public function forgot_password(ForgotRequest $request)
    {
        $validated = $request->validated();
        return $this->authinterface->forget_password($validated);
    }



    public  function verify_email(Request $request)
    {
        $validated = $request->validate([
            'verification' => 'required|exists:verifications,code',
        ]);

        $verification =  Verification::where('code', $validated['verification'])->first();
        if ($verification->is_used) {
            return response()->json(['error' => 'this email has been verified']);
        }
        DB::connection()->beginTransaction();
        $verification = Verification::where('code', $validated['verification'])->first();
        if ($verification) {
            $verification->update(['is_used' => true]);

            $user = User::find($verification->user_id);
            if ($user) {
                $user->update(['is_verified' => true]);

                Wallet::create([
                    'account_number' => $this->generateRandomCode(),
                    'current_amount' => 0.0,
                    'user_id' => $user->id
                ]);
            }
        }
        DB::commit();
        return response()->json(['word' => 'Your email has been verified successfully.'], 200);
    }


    public function fetchuserdata()
    {
        return response()->json(['data' => auth()->user()], 200);
    }


    public function logout(Request $request)
    {
        $user = $request->user();

        $user->tokens()->update(['revoked' => true]);

        return response()->json([
            'word' => 'Logged out'
        ], 200);
    }

    public function reset_password(ResetPasswordRequest $request)
    {
        $validated = $request->validated();
        return $this->authinterface->reset_password($validated);
    }
}
