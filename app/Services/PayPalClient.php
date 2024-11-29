<?php

namespace App\Services;

use PayPalCheckoutSdk\Core\PayPalHttpClient;
use PayPalCheckoutSdk\Core\SandboxEnvironment;
use PayPalCheckoutSdk\Core\ProductionEnvironment;

class PayPalClient
{
    public static function client()
    {
        $environment = config('app.env') === 'production'
            ? new ProductionEnvironment(env('PAYPAL_CLIENT_ID'), env('PAYPAL_SECRET'))
            : new SandboxEnvironment(env('PAYPAL_CLIENT_ID'), env('PAYPAL_SECRET'));

        return new PayPalHttpClient($environment);
    }
}