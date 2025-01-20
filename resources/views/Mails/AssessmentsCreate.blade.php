<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details Mail</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f9f9f9;
        }
        .header {
            font-size: 18px;
            margin-bottom: 20px;
        }
        .details, .assessment {
            margin-bottom: 20px;
        }
        .details p, .assessment p {
            margin: 5px 0;
        }
        .footer {
            font-size: 14px;
            color: #666;
        }
        .graph-image {
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            Hello Keeran,
        </div>
        <p>One assessment is happening. Below are the user details:</p>
        
        <div class="details">
            <p><strong>Name:</strong> {{ $user->name }}</p>           
            <p><strong>Email:</strong> {{ $user->email }}</p>           
            <p><strong>Gender:</strong> {{ $user->gender }}</p>
            <p><strong>Country:</strong> {{ $user->country->name }}</p>
            <p><strong>Access Code:</strong> {{ $user->access_code }}</p>
        </div>

        @if ($assessmentResult)
            <div class="assessment">
                <h3>Assessment Result</h3>
                <p><strong>Style:</strong> {{ $assessmentResult->style }}</p>
                <p><strong>Result:</strong> {{ $assessmentResult->category_result }}</p>
               
            </div>
        @else
            <p>No assessment results available for this user.</p>
        @endif

        <div class="footer">
            Thank you,<br>
            The Team
        </div>
    </div>
</body>
</html>
