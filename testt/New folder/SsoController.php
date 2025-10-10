<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Redirect;

use App\Models\User;

use App\Services\SsoService;
use Illuminate\Support\Facades\Cookie;


class SsoController extends Controller
{
    public function signin()
    {
        $redirectUrl = route('sso.auth');
        $baseUrl = match (env('APP_ENV')) {
            'local' => 'http://localhost/pertamina/public/sso-login',
            'dev'   => 'https://sso-dev.universitaspertamina.ac.id/sso-login',
            'live'  => 'https://sso.universitaspertamina.ac.id/sso-login',
            default => 'https://sso-dev.universitaspertamina.ac.id/sso-login',
        };

        return Redirect::to($baseUrl . '?redirect_url=' . urlencode($redirectUrl));
    }

    public function auth(Request $request)
    {
        $username = $request->query('username');
        $token_login = $request->query('token');

        if (!$username || !$token_login) {
            return redirect('logout');
        }

        $url = match (env('APP_ENV')) {
            'local' => "http://localhost/pertamina/public/sso-check?" . http_build_query([
                'token' => $token_login,
                'username' => $username
            ]),
            'live'  => "https://sso.universitaspertamina.ac.id/sso-check?" . http_build_query([
                'token' => $token_login,
                'username' => $username
            ]),
            default => "https://sso-dev.universitaspertamina.ac.id/sso-check?" . http_build_query([
                'token' => $token_login,
                'username' => $username
            ]),
        };
        $response = Http::timeout(5)
            ->get($url);


        if (!$response->successful()) {
            return redirect('logout');
        }

        //cek user database
        $user = User::where('username', $username)->first();

        if (!$user) {
            return redirect()->away('https://sso-dev.universitaspertamina.ac.id/login');
        }

        // Login ke Laravel
        Auth::login($user);
        session(['role' => strtolower($user->role->nama ?? '')]);

        // Redirect ke dashboard Senja
        return redirect('/senja')
            ->withCookie(cookie('username', $username, 1440))
            ->withCookie(cookie('token_login', $token_login, 1440));
    }

    public function signout()
    {
        return redirect()->route('logout');
    }
}
