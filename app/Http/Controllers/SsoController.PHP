<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class SsoController extends Controller
{
    public function ssoLogin(Request $request)
    {

        $username = $request->query('username');
        $token = $request->query('token_login');
        $ssoMode = config('sso.mode');

        dd($username, $token, $ssoMode);

        $user = User::where('username', $username)->first();

        if ($ssoMode) {
            $checkToken = $request->query('token');
            $checkUsername = $request->query('username');

            $response = Http::get("https://sso.universitaspertamina.ac.id/sso-check", [
                'token' => $checkToken,
                'username' => $checkUsername
            ]);

            if (!$response->succesful()) {
                return response()->json(['message' => 'SSO login faild'], 401);
            }
        }

        $user = User::where('username', $username)->first();

        if (!$user) {
            return redirect('https://sso.universitaspertamina.ac.id/login');
        }

        if (!$user->role_id) {
            return abort(403, 'User does not have a role assigned');
        }


        Auth::login($user);
        session(['role' => $user->role->nama ?? '']);

        return redirect('/senja')
            ->withCookie(cookie('token_login', $token, 60))
            ->withCookie(cookie('username', $username, 60));
    }

    public function logout(Request $request)
    {
        $token = $request->cookie('token_login');
        $username = $request->cookie('username');

        Auth::logout();

        return redirect("https://sso.universitaspertamina.ac.id/sso-logout?token=$token&username=$username")
            ->withCookie(cookie()->forget('token_login'))
            ->withCookie(cookie()->forget('username'));
    }

    public function updateUser(Request $request)
    {
        $username = $request->input('username');
        $namaBaru = $request->input('nama_baru');

        $user = User::where('name', $username)->first();

        if ($user) {
            $user->update(['name' => $namaBaru]);
            return response()->json(['status' => 'ok']);
        }

        return response()->json(['status' => 'user not found'], 404);
    }
}
