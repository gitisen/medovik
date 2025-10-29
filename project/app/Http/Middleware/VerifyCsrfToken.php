<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;
use Illuminate\Contracts\Support\Responsable;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Cookie;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array
     */
    protected $except = [
        // CHECKOUT
        'checkout/payment/paytm-notify',
        'checkout/payment/razorpay-notify',
        'cflutter/notify',
        'checkout/payment/ssl-notify',
        'checkout/finish',
        // SUBSCRIPTION
        'user/paytm-notify',
        'user/razorpay-notify',
        'uflutter/notify',
        'user/ssl-notify',
        // DEPOSIT
        'user/deposit/paytm-notify',
        'user/deposit/razorpay-notify',
        'dflutter/notify',
        'user/deposit/ssl-notify',
        // CHECKOUT
        'checkout/payment/yoo-submit'
    ];

    protected function addCookieToResponse($request, $response)
    {
        $config = config('session');

        if ( ! $response instanceof Response)
        {
            $response = new Response($response);
        }

        // return $response->prepare($request);

        if ($response instanceof Responsable) {
            $response = $response->toResponse($request);
        }

        $response->headers->setCookie(
            new Cookie(
                'XSRF-TOKEN', $request->session()->token(), $this->availableAt(60 * $config['lifetime']),
                $config['path'], $config['domain'], $config['secure'], false, false, $config['same_site'] ?? null
            )
        );

        return $response;
    }
}
