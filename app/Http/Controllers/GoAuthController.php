<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class GoAuthController extends Controller
{
    protected $apiUrl;

    public function __construct()
    {
        $baseApi = config('services.api.base');

        $apiUrl = $baseApi;
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $baseApi = config('services.api.base');

        $validated = $request->validate([
            'user_id' => 'required|string|min:4|max:8',
            'password' => 'required|string|min:8|max:30',
        ]);

        $response = Http::post($baseApi . '/login', [
            'user_id' => $request->user_id,
            'password' => $request->password
        ]);

        if ($response->successful()) {
            $student_id = substr($request->user_id,3);

            $response = Http::get($baseApi . "/student/{$student_id}");
            $student_data = $response->json();

            $response = Http::get($baseApi . '/interest');
            $interests = $response->json();

            session(['user' => $student_data]);

            $response = Http::get($baseApi . '/subject-joined/by-student/' . $student_data["student_id"]);

            if ($response->successful()) {
                $prevJoinedCourses = $response->json();

                for ($i=0; $i < count($prevJoinedCourses); $i++) {
                    $response = Http::get($baseApi . '/subject/' . $prevJoinedCourses[$i]["subject_id"]);
                    $subjectData = $response->json();

                    $prevJoinedCourses[$i] = array_merge($prevJoinedCourses[$i], $subjectData);
                }

                return view('pages.home', compact('interests', 'prevJoinedCourses'));
            }

            die();

            return view('pages.home', compact('interests'));
        }

        return back()->withErrors([
            'student_id' => 'The provided credentials do not match our records.',
        ])->onlyInput('student_id');
    }

    public function username()
    {
        return 'student_id';
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $response = Http::post("{$this->apiUrl}/student", $request->only('name', 'email', 'password'));

        if ($response->successful()) {
            return redirect()->route('login')->with('success', 'Registered successfully. Please login.');
        }

        return back()->withErrors('Sign up failed')->withInput();
    }

    public function logout(Request $request)
    {
        Session::forget('go_api_token');

        $request->session()->invalidate();
        $request->session()->flush();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
