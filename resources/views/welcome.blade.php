
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laundry Raa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: #f8f5f2;
        }

        .welcome-card {
            background: #fffdfb;
            box-shadow: 0 5px 20px rgba(117, 107, 120, 0.10);
        }

        .login-btn {
            background: #d8d1eb;
            color: #5d5278;
        }

        .login-btn:hover {
            background: #c9c0e2;
        }

        .register-btn {
            background: #c8d9ce;
            color: #405749;
        }

        .register-btn:hover {
            background: #b7cbbd;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center">

    <div class="welcome-card p-10 rounded-2xl text-center max-w-lg w-full mx-4">

        <h1 class="text-3xl font-bold text-[#756b78]">
            Laundry Raa
        </h1>

        <p class="text-[#8b8189] mt-3">
            Sistem Informasi Manajemen Laundry
        </p>

        <div class="mt-8 flex justify-center gap-4">

            <a href="{{ route('login') }}"
               class="login-btn px-6 py-3 rounded-lg transition duration-200">
                Login
            </a>

            <a href="{{ route('register') }}"
               class="register-btn px-6 py-3 rounded-lg transition duration-200">
                Register
            </a>

        </div>

    </div>

</body>
</html>
