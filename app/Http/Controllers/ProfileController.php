<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class ProfileController extends Controller
{
    public function showProfile()
    {
        if (!session()->has('user')) {
            return redirect('/login');
        }

        $baseApi = config('services.api.base');

        $user = Session::get('user');

        $response = Http::get($baseApi . "/interest/" . $user['interest_id']);
        $interest = $response->json();

        return view('profile.view', compact('user', 'interest'));
    }

    public function showEditProfile()
    {
        if (!session()->has('user')) {
            return redirect('/login');
        }

        $user = Session::get('user');

        return view('profile.edit', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $baseApi = config('services.api.base');

        $validated = $request->validate([
            'phone_number' => [
                'required',
                'regex:/^0[0-9]{9,15}$/'
            ],
            'residence' => 'required|string|min:3|max:20'
        ]);

        $user = Session::get('user');

        $response = Http::put($baseApi . '/student/' . $user['student_id'], [
            'phone_number' => $request->phone_number,
            'residence' => $request->residence
        ]);

        if ($response->successful()) {
            $response = Http::get($baseApi . "/student/" . $user['student_id']);
            $newUserData = $response->json();

            session(['user' => $newUserData]);

            return redirect('/profile')->with('success', 'Update data successful!');
        }

        return redirect()->back()->with('error', 'Update data failed. Try again');
    }
}
