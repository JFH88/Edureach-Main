<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: rgb(190 242 100 / var(--tw-bg-opacity, 1));
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .quiz-container {
            background: white;
            border-radius: 20px;
            padding: 0;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: #4ade80;
            color: rgb(255 255 255 / var(--tw-text-opacity, 1));
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 20px 20px 0 0;
        }

        .header h1 {
            font-size: 18px;
            font-weight: 600;
        }

        .timer {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .timer::before {
            content: "⏱";
        }

        .progress-bar {
            padding: 20px;
            background: white;
        }

        .progress-container {
            display: flex;
            gap: 8px;
            align-items: center;
            margin-bottom: 30px;
        }

        .progress-item {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 600;
            border: 2px solid #e0e0e0;
            background: white;
            color: #888;
        }

        .progress-item.completed {
            background: #4CAF50;
            border-color: #4CAF50;
            color: white;
        }

        .progress-item.answered {
            background: rgb(255, 193, 7);
            border-color: rgb(255, 193, 7);
            color: white;
        }

        .progress-item.error {
            background: #ff6b6b;
            border-color: #ff6b6b;
            color: white;
        }

        .progress-item.current {
            background: rgb(255, 193, 7);
            border-color: rgb(255, 193, 7);
            color: white;
        }

        .progress-item.clickable {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .progress-item.clickable:hover {
            transform: scale(1.1);
        }

        .question {
            padding: 0 20px 30px;
            background: white;
        }

        .question h2 {
            font-size: 18px;
            color: #333;
            line-height: 1.4;
            margin-bottom: 40px;
        }

        .answers {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 30px;
        }

        .answer-option {
            padding: 18px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .answer-option:hover {
            border-color: rgb(255, 193, 7);
            background: #f8f9ff;
        }

        .answer-option.selected {
            background: rgb(255, 193, 7);
            border-color: rgb(255, 193, 7);
            color: white;
        }

        .answer-label {
            font-weight: 600;
            color: #888;
            min-width: 20px;
        }

        .answer-option.selected .answer-label {
            color: white;
        }

        .actions {
            padding: 20px;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .submit-btn {
            background: #ffc107;
            color: rgb(255 255 255 / var(--tw-text-opacity, 1));
            border: none;
            padding: 15px 40px;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }

        .submit-btn:hover {
            background: #ffb300;
            transform: translateY(-2px);
        }

        .submit-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }

        @media (max-width: 480px) {
            .quiz-container {
                margin: 10px;
                max-width: none;
            }

            .progress-item {
                width: 30px;
                height: 30px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8" style="background-color: rgb(190 242 100 / var(--tw-bg-opacity, 1))">
    <div class="quiz-container">
        <div class="header">
            <h1>Update Profile</h1>
        </div>

            <div class="bg-white rounded-lg shadow-lg p-6 sm:p-8 w-full max-w-xs sm:max-w-sm md:max-w-md">
                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                            <div class="list-disc list-inside space-y-1">
                                <div>{{ $error }}</div>
                            </div>
                        </div>
                    @endforeach
                @endif
                <div class="flex flex-col items-center">
                    <div class="w-full">
                        <form method="POST" action="{{ url('/profile/edit') }}">
                            @csrf
                            <div class="mb-4">
                                <label for="phone_number" class="block text-sm sm:text-base font-medium text-gray-700">Phone Number</label>
                                <input name="phone_number" type="text" id="phone_number" value="{{ old('phone_number', $user['phone_number']) }}" placeholder="Phone Number" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-400 sm:text-sm">
                            </div>
                            <div class="mb-4">
                                <label for="residence" class="block text-sm sm:text-base font-medium text-gray-700">Residence</label>
                                <input name="residence" type="text" id="residence" value="{{ old('residence', $user['residence']) }}" placeholder="Residence" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-green-400 sm:text-sm">
                            </div>

                            <button type="submit" class="w-full px-4 sm:px-6 py-2 text-sm sm:text-base text-white font-semibold rounded-lg shadow-md hover:opacity-90" style="background-color: #4ade80">Save Changes</button>
                            <br><br>
                        </form>
                        <a href="{{ url('/profile') }}">
                                <button class="w-full px-4 sm:px-6 py-2 text-sm sm:text-base text-white font-semibold rounded-lg shadow-md hover:opacity-90" style="background-color: #4ade80">Back</button>
                            </a>
                    </div>
                </div>
            </div>
    </div>
</body>
</html>
