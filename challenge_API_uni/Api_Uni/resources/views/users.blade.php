<!DOCTYPE html>
<html>
<head>
    <title>Users API</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h1>Users API</h1>

<form method="GET" class="mb-3">
    <input type="text" name="search" class="form-control"
           placeholder="Kerko perdorues...">
</form>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Emri</th>
        <th>Email</th>
        <th>Qyteti</th>
    </tr>

    @foreach($users as $user)
    <tr>
        <td>{{ $user['id'] }}</td>
        <td>{{ $user['name'] }}</td>
        <td>{{ $user['email'] }}</td>
        <td>{{ $user['address']['city'] }}</td>
    </tr>
    @endforeach
</table>

</body>
</html>
