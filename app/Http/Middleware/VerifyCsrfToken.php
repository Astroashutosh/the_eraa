<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
     // $except = ['/login/NameOfMethod' ]
    protected $except = [
        //
          //'cp/ipn',
          'pay/return',
          'pay/callback',
          'pay/notify',
          'payment/confirmation',
          
    ];
}
