<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class QuizController extends Controller
{
    public function showIntro($subject_id)
    {
        if (!session()->has('user')) {
            return redirect('/login');
        }

        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . "/subject/{$subject_id}");
        $subject = $response->json();

        return view('quiz.intro', compact('subject'));
    }

    public function showQuiz($subject_id)
    {
        if (!session()->has('user')) {
            return redirect('/login');
        }

        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . "/quiz/by-subject/{$subject_id}");
        $quizesRaw = $response->json();

        $i = 0;

        $quizes = array_map(function ($item) {
            global $i;
            $i = $i + 1;
            return (object) [
                'id' => $i,
                'question' => $item["question"],
                'answers' => [
                    (object) [ 'label' => "a", 'text' => $item["option_a"] ],
                    (object) [ 'label' => "b", 'text' => $item["option_b"] ],
                    (object) [ 'label' => "c", 'text' => $item["option_c"] ],
                    (object) [ 'label' => "d", 'text' => $item["option_d"] ]
                ]
            ];
        }, $quizesRaw);

        $response = Http::get($baseApi . "/subject/{$subject_id}");
        $subject = $response->json();

        return view('quiz.quiz', compact('subject', 'quizes'));
    }

    public function showOutro(Request $request)
    {
        if (!session()->has('user')) {
            return redirect('/login');
        }

        $baseApi = config('services.api.base');

        $subject_id = $request->input('subject_id');

        $answers = $request->except(['subject_id']);

        $response = Http::get($baseApi . "/subject/{$subject_id}");
        $subject = $response->json();

        $response = Http::get($baseApi . "/quiz/by-subject/{$subject_id}");
        $quiz = $response->json();

        $totalTrue = 0;

        for ($i = 0; $i < count($answers); $i++) {
            if ($answers[$i+1] == $quiz[$i]["correct_answer"]) {
                $totalTrue++;
            }
        }

        $score = ($totalTrue / count($answers)) * 100;
        $score = round($score, 2);

        return view('quiz.outro', compact('subject', 'score'));
    }
}
