<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $baseApi = config('services.api.base');

        $response = Http::post($baseApi . '/login', [
            'email' => $request->email,
            'password' => $request->password,
        ]);

        if ($response->successful()) {
            $data = $response->json();

            session([
                'api_token' => $data['token'] ?? null,
                'user' => $data['user'] ?? null,
            ]);

            return redirect('/dashboard');
        }

        return back()->withErrors([
            'email' => $response->json()['message'] ?? 'Login failed.',
        ])->withInput();
    }
}
