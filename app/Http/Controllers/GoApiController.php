<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class GoApiController extends Controller
{
    public function getStudents()
    {
        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . '/student');

        if ($response->successful()) {
            return $response->json();
        }

        return response()->json(['error' => 'API call failed'], 500);
    }

    public function getInterests()
    {
        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . '/interest');

        if ($response->successful()) {
            $interests = $response->json();

            $user = session('user');
            if ($user) {
                $response = Http::get($baseApi . '/subject-joined/by-student/' . $user["student_id"]);

                if ($response->successful()) {
                    $prevJoinedCourses = $response->json();

                    for ($i=0; $i < count($prevJoinedCourses); $i++) {
                        $response = Http::get($baseApi . '/subject/' . $prevJoinedCourses[$i]["subject_id"]);
                        $subjectData = $response->json();

                        $prevJoinedCourses[$i] = array_merge($prevJoinedCourses[$i], $subjectData);
                    }

                    return view('pages.home', compact('interests', 'prevJoinedCourses'));
                }
            } else {
                return view('pages.home', compact('interests'));
            }
        }

        return response()->json(['error' => 'API call failed'], 500);
    }
}
