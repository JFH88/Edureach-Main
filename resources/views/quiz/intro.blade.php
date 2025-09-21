<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quiz - Mathematics</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-lime-300 text-gray-800 min-h-screen flex flex-col justify-between items-center p-4">
    <div class="w-full flex justify-between items-center">
        <button> </button>

        <div class="flex gap-4 text-orange-600 text-xl"> </div>
    </div>

    <div class="bg-white rounded-full w-80 h-80 flex flex-col items-center justify-center shadow-xl mt-10">
        <span><b>Quiz</b></span>
        <h1 class="text-2xl font-semibold mb-4">{{ $subject['subject_name'] }}</h1>
        <span>Are you ready?</span>
        <a href="{{ url('/quiz/' . $subject['subject_id']) }}">
            <button class="mt-6 px-6 py-3 bg-green-500 text-white rounded-md shadow hover:bg-green-600">
                Start
            </button>
        </a>
    </div>

    <div class="mb-6">
        <div class="bg-white rounded-full px-8 py-2 flex gap-10 items-center shadow">
            <a href="{{ url('/') }}" class="text-center">
                <i class="fas fa-home text-gray-600"></i>
                <p class="text-sm">Home</p>
            </a>
            <div class="relative group inline-block cursor-pointer">
                <div class="text-center">
                    <i class="fas fa-question text-gray-600"></i>
                    <p class="text-sm">FAQ's</p>
                </div>
                <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-max px-2 py-1 text-sm text-white bg-gray-800 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                    Taking quizzes can boost your memory
                </div>
            </div>
        </div>
    </div>
</body>
</html>
