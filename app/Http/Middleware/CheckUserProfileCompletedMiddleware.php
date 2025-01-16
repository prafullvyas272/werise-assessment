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
        $userCode = Auth::user()->access_code;
        if (!$userCode) {
            return to_route('access-code');
        }
        
        
            // if (!Arr::exists($data , "profile_completed") ||  !$data["profile_completed"]){
            //     return to_route("profile.information");
            // }
        
        return $next($request);

    }
}
