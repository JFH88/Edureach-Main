<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class SubjectController extends Controller
{
    public function showSubjects($interest_id)
    {
        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . "/subject/by-interest/{$interest_id}");
        $subjects = $response->json();

        return view('pages.subject', compact('subjects'));
    }

    public function showCourse($subject_id)
    {
        if (!session()->has('user')) {
            return redirect('/login');
        }

        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . "/learning-material/by-subject/{$subject_id}");
        $learningMaterial = $response->json()[0];

        $response = Http::get($baseApi . "/subject/{$subject_id}");
        $subject = $response->json();

        $response = Http::get($baseApi . "/image-source/subject/{$subject_id}");
        $imageSrc = $response->json();

        $imageUrl = $baseApi . "/public/" . $imageSrc[0]["file_path_name"];

        $user = Session::get('user');

        $response = Http::get($baseApi . "/subject-joined/by-student/{$user['student_id']}");
        $prevJoinedData = $response->json();

        $hasJoinedBefore = false;

        foreach ($prevJoinedData as $key => $value) {
            if ($value['subject_id'] == $subject_id) {
                $hasJoinedBefore = true;
                break;
            }
        }

        if (!$hasJoinedBefore) {
            $response = Http::post($baseApi . "/subject-joined", [
                'subject_id' => (integer) $subject_id,
                'student_id' => (integer) $user['student_id'],
            ]);
        }

        return view('subjects.course', compact('learningMaterial', 'subject', 'imageUrl'));
    }

    public function showSubSubjects($id)
    {
        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . "/learning-material/by-subject/{$id}");
        $subSubjects = $response->json();

        return view('pages.subtopics', compact('subSubjects'));
    }

    public function showSubDetail($id)
    {
        $response = Http::get("https://your-api-url.com/api/sub-subjects/$id");

        if ($response->successful()) {
            $sub = $response->json();
            return view('subjects.detail', compact('sub'));
        } else {
            return abort(500, 'API Error');
        }
    }
}
