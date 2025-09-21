<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Course - Derivatives</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-white text-gray-800">

    <div class="max-w-4xl mx-auto p-6">
        <div class="flex justify-between items-center mb-6">
            <a href="{{ url()->previous() }}" class="text-orange-500 font-semibold text-lg">
                <i class="fas fa-chevron-left mr-2"></i> Back
            </a>
            <div class="flex gap-6 text-orange-500 text-2xl">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
            <div class="rounded-xl overflow-hidden shadow-md">
                <img src="{{ $imageUrl }}" alt="Course image" class="w-full h-auto">
            </div>

            <div>
                <div class="mb-4 flex flex-col md:flex-row md:items-center md:justify-between">
                    <h1 class="text-2xl font-bold">{{ $subject['subject_name'] }}</h1>
                </div>

                <p class="text-base text-gray-700 leading-relaxed mb-6">
                    {{ $learningMaterial['content'] }}
                </p>

                <a href="{{ url('/quiz/start/' . $subject['subject_id']) }}"
                   class="block text-center w-full bg-green-500 text-white font-semibold py-3 rounded-full hover:bg-green-600 transition duration-200">
                    Take Quiz
                </a>
            </div>
        </div>
    </div>
</body>
</html>
