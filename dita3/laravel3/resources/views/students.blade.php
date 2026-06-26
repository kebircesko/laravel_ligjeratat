<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students</title>

    <style>
        body {
            font-family: Arial;
            background: #f0f2f5;
        }

        h1 {
            text-align: center;
        }

        .container {
            max-width: 600px;
            margin: auto;
        }

        .card {
            display: flex;
            align-items: center;
            gap: 15px;
            background: white;
            padding: 15px;
            margin: 10px 0;
            border-radius: 12px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            transition: 0.2s;
        }

        .card:hover {
            transform: scale(1.02);
        }

        .img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ddd;
        }

        .info {
            flex: 1;
        }

        .name {
            font-size: 18px;
            font-weight: bold;
        }

        .btn {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .edit {
            background: blue;
            color: white;
        }

        .delete {
            background: red;
            color: white;
        }
    </style>
</head>
<body>

<h1>Lista e Studenteve</h1>

<div class="container">
@foreach($students as $key => $student)

<div class="card">

    <img class="img" src="{{ $student['foto'] }}" alt="student">

    <div class="info">
        <p>#{{ $key + 1 }}</p>
        <span class="name">{{ $student['emri'] }}</span>
        <p>Mosha: {{ $student['mosha'] }} vjeç</p>

        @if($student['mosha'] >= 21)
            <p style="color:green;">Adult</p>
        @else
            <p style="color:orange;">Young</p>
        @endif
    </div>

</div>

@endforeach
</div>

</body>
</html>
