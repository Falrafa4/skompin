<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SKOMPIN - Login</title>

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/global.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/login.css') }}">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Fontawesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>
    <div class="container bg-light p-5 border rounded mt-5" style="width: 50%">
        <h1>Selamat Datang di SKOMPIN!</h1>
        <p>Silahkan masuk untuk melanjutkan</p>
        <form action="">
            <div class="input-group mb-3">
                <span class="input-group-text" id="basic-addon1">
                    <i class="fas fa-user"></i>
                </span>
                <input type="text" class="form-control" placeholder="Username" aria-label="Username"
                    aria-describedby="basic-addon1" required>
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text" id="basic-addon1">
                    <i class="fas fa-lock"></i>
                </span>
                <input type="password" class="form-control" placeholder="Password" aria-label="Password"
                    aria-describedby="basic-addon1" required>
            </div>
            <div class="input-group mb-3">
                <select class="form-select" name="role" id="role">
                    <option selected hidden disabled>Login Sebagai</option>
                    <option value="Siswa">Siswa</option>
                    <option value="Manajemen">Manajemen</option>
                    <option value="Administrator">Admin</option>
                </select>
            </div>

            <button type="submit" class="btn btn-outline-dark">Masuk</button>
        </form>
    </div>
</body>

</html>
