<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Http\Requests\UpdatePaymentRequest;
use App\Models\Payment;
use App\Enums\PaymentsStatusEnum;
use App\Enums\PaymentTypeEnum;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Laravel\Cashier\Cashier;
use Inertia\Inertia;

class PaymentController extends Controller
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
    public function create($userId)
    {
        $payment= \App\Models\Payment::create([
            "status" => PaymentsStatusEnum::Pending,
            "type" =>PaymentTypeEnum::Assessment,
            //"user_id" =>Auth::id(),
            "user_id" => $userId,
            "paid_to"=>0,
            "units" => 1,
            "unit_price" => 479,
            "total_amount"=> 479
        ]);
        
        $getUsers = User::where('id',$userId)->first();
        

        return $getUsers->checkout(env('STRIPE_PRICE_ID', 'price_1QD0hUFT6ls29prud3lGDl47') ,
                [
                    'success_url' => route('assessments.success') .'?session_id={CHECKOUT_SESSION_ID}' ,
                    'cancel_url' => route('assessments.cancel') ,
                    'metadata' => ['order_id' => $payment->id],
                    'allow_promotion_codes' => true
                ]
            );

        // return \Illuminate\Support\Facades\Auth::user()->checkout(env('STRIPE_PRICE_ID', 'price_1QD0hUFT6ls29prud3lGDl47') ,
        //         [
        //             'success_url' => route('assessments.success') .'?session_id={CHECKOUT_SESSION_ID}' ,
        //             'cancel_url' => route('assessments.cancel') ,
        //             'metadata' => ['order_id' => $payment->id],
        //             'allow_promotion_codes' => true
        //         ]
        //     );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePaymentRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Payment $payment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePaymentRequest $request, Payment $payment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payment $payment)
    {
        //
    }

    /**
     * Payment success the specified resource from storage.
     */
    public function paymentSuccess(Request $request)
    {
        $session = Cashier::stripe()->checkout->sessions->retrieve($request->get("session_id"));
        if ($session->payment_status != 'paid')
            return redirect(\route("assessments.pay"));

        $payment_id = $session['metadata']['order_id'] ?? null;

        $payment= Payment::findOrfail($payment_id);

        $payment->update([
            "status" => PaymentsStatusEnum::Successful
        ]);

        $userId = $payment->user_id;
        $payment= User::findOrfail($userId);

        $users = User::where('id',$userId)->first();
        $users->update([
            "data->profile_completed"=> 1,
            "active_status"=> 1
        ]);

        Auth::login($users);
        return \Illuminate\Support\Facades\Redirect::route("assessments.thank-you-for-your-purchase");
    }

    public function paymentCancel(Request $request)
    {
        return Inertia::render("AssessmentPay" , [
            'user'=> Auth::user(),
        ]);
    }

}
