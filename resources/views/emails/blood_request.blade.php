<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Urgent Blood Request</h1>
    <p>Blood Group: {{ $bloodRequest->blood_group }}</p>
    <p>Units: {{ $bloodRequest->units }}</p>
    <p>City: {{ $bloodRequest->city }}</p>
</body>
</html>