<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PlacementTestController extends Controller
{
    public function showIntro(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:30',
            'phone_number' => [
                'required',
                'regex:/^0[0-9]{9,15}$/'
            ],
            'residence' => 'required|string|min:3|max:20',
            'password' => 'required|string|min:8|max:30',
        ]);

        session([
            'form_data.name' => $validated['name'],
            'form_data.phone_number' => $validated['phone_number'],
            'form_data.residence' => $validated['residence'],
            'form_data.password' => $validated['password'],
        ]);

        return view('placements.intro');
    }

    public function showPlacementTest()
    {
        $baseApi = config('services.api.base');

        $response = Http::get($baseApi . "/placement-test");
        $placementTestRaw = $response->json();

        $i = 0;

        $placementTests = array_map(function ($item) {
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
        }, $placementTestRaw);

        return view('placements.test', compact('placementTests'));
    }

    public function showOutro(Request $request)
    {
        $baseApi = config('services.api.base');

        $answers = $request->except(['subject_id']);

        $response = Http::get($baseApi . "/interest");
        $interests = $response->json();

        $response = Http::get($baseApi . "/placement-test");
        $placementTests = $response->json();

        $interestCorrects = [];
        foreach ($interests as $interest) {
            $interestCorrects[] = (object)[
                'id' => $interest["interest_id"],
                'name' => $interest["interest_name"],
                'total_correct' => 0
            ];
        }

        $totalTrue = 0;

        for ($i = 0; $i < count($answers); $i++) {
            if ($answers[$i+1] == $placementTests[$i]["correct_answer"]) {
                $totalTrue++;

                foreach ($interestCorrects as $interestCorrect) {
                    if ($interestCorrect->id === $placementTests[$i]["interest_id"]) {
                        $interestCorrect->total_correct += 1;
                        break;
                    }
                }
            }
        }

        $newUserData = [
            "id" => 0,
            "name" => "",
            "total_correct" => -1,
            "user_id" => ""
        ];

        foreach ($interestCorrects as $interestCorrect) {
            if ($interestCorrect->total_correct > $newUserData["total_correct"]) {
                $newUserData["id"] = $interestCorrect->id;
                $newUserData["name"] = $interestCorrect->name;
                $newUserData["total_correct"] = $interestCorrect->total_correct;
                break;
            }
        }

        $formData = session('form_data', []);

        if (empty($formData)) {
            return redirect()->route('placement-test.start')->with('error', 'Something went wrong. Please fill the form again.');
        }

        $tempData = [
            'username' => '',
            'password' => $formData['password'],
            'name' => $formData['name'],
            'phone_number' => $formData['phone_number'],
            'residence' => $formData['residence'],
            'interest_id' => (integer)$newUserData["id"]
        ];

        $response = Http::post($baseApi . '/student', $tempData);

        if ($response->successful()) {
            $data;

            $body = $response->body();

            preg_match_all('/\{([^}]+)\}/', $body, $matches);

            if (isset($matches[1][1])) {
                $fields = $matches[1][1];

                $pairs = explode(',', $fields);
                $result = [];

                foreach ($pairs as $pair) {
                    if (Str::startsWith($pair, '"Interest":')) {
                        break;
                    }
                    [$key, $value] = explode(':', $pair);

                    $result[trim($key, " \"'")] = trim($value, " \"'");
                }

                $data = $result;
            }

            $student_id = $data["student_id"];

            $user_id = "STD" . (string) $student_id;

            $newUserData["user_id"] = $user_id;

            $response = Http::get($baseApi . "/student/{$student_id}");
            $student_data = $response->json();

            session(['user' => $student_data]);

            session()->forget('form_data');

            return view('placements.outro', compact('newUserData'));
        }
    }
}
