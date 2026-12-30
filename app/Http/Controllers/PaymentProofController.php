<?php

namespace App\Http\Controllers;

use App\Models\DuesBill;
use App\Models\PaymentProof;
use Illuminate\Http\Request;

class PaymentProofController extends Controller
{
    public function __invoke(Request $request, DuesBill $bill)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $bill->member_id === $user->member?->id, 403);
        $proof = PaymentProof::where('dues_bill_id', $bill->id)->firstOrFail();

        return response(base64_decode($proof->content), 200, [
            'Content-Type' => $proof->mime,
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
