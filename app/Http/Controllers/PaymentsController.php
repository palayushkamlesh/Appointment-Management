<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Charge;
use App\Models\Payments;
use Illuminate\Support\Facades\Auth;

class PaymentsController extends Controller
{
    public function index()
    {
        $payments = Payments::where('users_id', Auth::id())->get();
        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        return view('payments.create');
    }

    public function store(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $charge = Charge::create([
                'amount' => $request->input('amount') * 100, // amount in cents
                'currency' => 'usd',
                'source' => $request->input('stripeToken'),
                'description' => 'Payments Description',
            ]);

            // Store payment details in the database
            Payments::create([
                'users_id' => Auth::id(), // or any user ID you want to associate
                'stripe_charge_id' => $charge->id,
                'amount' => $request->input('amount'),
            ]);

            return redirect()->route('payments-index')->with('success', 'Payments successful!');
        } catch (\Exception $e) {
            return redirect()->route('payments-create')->withErrors('Payments failed: ' . $e->getMessage());
        }
    }
}
