<!-- 
Ky është versioni i vjetër me HTML të thjeshtë.
Është i komentuar dhe nuk përdoret në Laravel Blade modern.
-->
<!-- <!DOCTYPE html>
<!DOCTYPE html>
<html>
<head>
    <title>About</title>
</head>
<body>

    <h1>About Page</h1>

</body>
</html>

-->
{{-- Ky është koment në Blade -- }}

{{--Ky është më i sigurt dhe i preferuar në Laravel
KJO ËSHTË MËNYRA MODERNE NË LARAVEL (BLADE) 
--}}


@extends('layouts.app')

@section('content')
    <h1>About Page</h1>
    <p>Kjo është faqja About</p>
@endsection
