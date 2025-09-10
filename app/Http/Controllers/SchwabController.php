<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\SchwabToken;

class SchwabController extends Controller
{
    public function connect(Request $request)
    {
        $state = \Str::random(32);
        session(['schwab_oauth_state' => $state]);

        $params = http_build_query([
            'response_type' => 'code',
            'client_id'     => config('services.schwab.client_id'),
            'redirect_uri'  => config('services.schwab.redirect_uri'),
            'scope'         => 'read account trade marketdata', // adjust to your app
            'state'         => $state,
        ]);

        return redirect(config('services.schwab.auth_url') . '?' . $params);
    }

    public function callback(Request $request)
    {
        $state = $request->input('state');
        if ($state !== session('schwab_oauth_state')) {
            abort(403, 'Invalid state');
        }

        $code = $request->input('code');

        $resp = Http::asForm()->post(config('services.schwab.token_url'), [
            'grant_type'    => 'authorization_code',
            'code'          => $code,
            'redirect_uri'  => config('services.schwab.redirect_uri'),
            'client_id'     => config('services.schwab.client_id'),
            'client_secret' => config('services.schwab.client_secret'),
        ]);

        if (!$resp->ok()) {
            return back()->withErrors(['oauth' => 'Token exchange failed: '.$resp->body()]);
        }

        $tokens = $resp->json();

        // ✅ Save in DB
        SchwabToken::create([
            'access_token'  => $tokens['access_token'],
            'refresh_token' => $tokens['refresh_token'] ?? null,
            'expires_at'    => now()->addSeconds($tokens['expires_in']),
        ]);

        // ✅ Also save in session (for quick testing)
        session(['schwab_tokens' => $tokens]);

        return redirect()->route('schwab.testSandbox');
    }

    public function testSandbox()
    {
        $latest = SchwabToken::latest()->first();

        if (!$latest) {
            return redirect()->route('schwab.connect');
        }

        // Just return what’s in DB for now (later this will call SchwabService)
        return response()->json([
            'access_token' => $latest->access_token,
            'expires_at'   => $latest->expires_at,
        ]);
    }
}
