<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mathematics Result</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            background: rgb(190 242 100 / var(--tw-bg-opacity, 1));
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            width: 100%;
            max-width: 500px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            padding: 25px 20px;
            text-align: center;
        }

        .card-header {
            background-color: #4ade80;
            color: rgb(255 255 255 / var(--tw-text-opacity, 1));
            padding: 15px 20px;
            font-weight: bold;
            font-size: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
            margin: -25px -20px 20px;
        }

        .circle {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background-color: #27ae60;
            color: white;
            font-size: 26px;
            font-weight: bold;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 20px auto;
        }

        .congrats {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .wrong-section {
            text-align: left;
            margin-top: 20px;
        }

        .wrong-title {
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 10px;
        }

        .back-btn {
            display: inline-block;
            background-color: #4ade80;
            color: rgb(255 255 255 / var(--tw-text-opacity, 1));
            padding: 12px 25px;
            border-radius: 30px;
            font-weight: bold;
            text-decoration: none;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header">
            <span>Great Job!</span>
            <span>🎉</span>
        </div>

        <div class="congrats">Your interest is</div>
        <div class="circle">{{ $newUserData["name"] }}</div>

        <div class="congrats">Your user id</div>
        <div class="congrats">{{ $newUserData["user_id"] }}</div>

        <div class="congrats">(this user id will be used when you login)</div>

        <a href="/" class="back-btn">Back to Home</a>
    </div>
</body>
</html>
