<?php
// app/Http/Middleware/SsoCookieCheck.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

class SsoCookieCheck
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->cookie('token_login');
        $username = $request->cookie('username');

        if (!$token || !$username) {
            return redirect('https://sso.universitaspertamina.ac.id/login');
        }

        $client = new Client([
            'timeout' => 5, // timeout
        ]);

        try {
            $response = $client->get("http://10.10.10.20/sso-check", [
                'query' => [
                    'token' => $token,
                    'username' => $username
                ]
            ]);

            $body = $response->getBody()->getContents();
            $status = json_decode($body, true);

            if (!isset($status['status']) || $status['status'] !== true) {
                return redirect('https://sso-dev.universitaspertamina.ac.id/login');
            }
        } catch (\Exception $e) {
            return redirect('https://sso-dev.universitaspertamina.ac.id/login');
        }

        return $next($request);
    }
}
