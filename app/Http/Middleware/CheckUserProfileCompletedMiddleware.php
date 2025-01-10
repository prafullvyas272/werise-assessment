<?php

namespace App\Http\Middleware;

use App\Enums\PaymentTypeEnum;
use App\Models\Payment;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUserProfileCompletedMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $data=Auth::user()->data;
        $payment = Payment::where('user_id',Auth::user()->id)->where("type", PaymentTypeEnum::Assessment)->latest()->first();
        if ($payment && ($payment->status->value == 'f' || $payment->status->value == 'p')) {
            return to_route('assessments.cancel');
        }
        
        
            // if (!Arr::exists($data , "profile_completed") ||  !$data["profile_completed"]){
            //     return to_route("profile.information");
            // }
        
        return $next($request);

    }
}
