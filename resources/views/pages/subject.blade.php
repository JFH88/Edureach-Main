<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mathematics - Topics</title>
  <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-lime-300 font-sans min-h-screen flex flex-col">
  <div class="flex justify-between items-center p-4">
            <a href="{{ url('/') }}" class="text-orange-500 font-semibold text-lg">
                <i class="fas fa-chevron-left mr-2"></i> Back
            </a>
            <div class="flex gap-6 text-orange-500 text-2xl"> </div>
  </div>
  <br>
  <div class="flex-1 px-4 space-y-4">
    @foreach ($subjects as $subject)
        <a href="{{ url('/course/' . $subject['subject_id']) }}">
            @if ($loop->iteration % 3 == 1)
                <div class="rounded-2xl p-8 text-white text-xl font-semibold shadow-lg" style="background: linear-gradient(to right, #f6d365, #fda085);">
                    {{ $subject['subject_name'] }}
                </div>
            @elseif ($loop->iteration % 3 == 2)
                <div class="rounded-2xl p-8 text-white text-xl font-semibold shadow-lg" style="background: linear-gradient(to right, #667eea, #764ba2);">
                    {{ $subject['subject_name'] }}
                </div>
            @elseif ($loop->iteration % 3 == 0)
                <div class="rounded-2xl p-8 text-white text-xl font-semibold shadow-lg" style="background: linear-gradient(to right, #ff6a00, #ee0979);">
                    {{ $subject['subject_name'] }}
                </div>
            @endif
        </a>
        <br>
    @endforeach

    @if ($subject['subject_name'] == "geometri")
        <div class="rounded-2xl p-6 text-white text-xl font-semibold shadow-lg" style="background: linear-gradient(to right, #f6d365, #fda085);">
            Geometry
        </div>
    @endif
    @if ($subject['subject_name'] == "kalkulus")
        <div class="rounded-2xl p-6 text-white text-xl font-semibold shadow-lg" style="background: linear-gradient(to right, #667eea, #764ba2);">
            Calculus
        </div>
    @endif
    @if ($subject['subject_name'] == "aljabar")
        <div class="rounded-2xl p-6 text-white text-xl font-semibold shadow-lg" style="background: linear-gradient(to right, #ff6a00, #ee0979);">
            Algebra
        </div>
    @endif
  </div>
</body>
</html>
