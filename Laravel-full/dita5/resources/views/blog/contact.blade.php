<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Contact Page</title>
</head>
<body>
    <h1>Contact Page</h1>
    <form method="POST" action="{{route('store')}}">
        @csrf
        <input type="text" name="title">
        <input type="submit" value="Send">
    </form>
</body>
</html>