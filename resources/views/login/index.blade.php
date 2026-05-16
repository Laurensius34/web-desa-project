<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex items-center justify-center min-h-screen bg-gray-100">

    <div class="w-full max-w-sm p-6 bg-white rounded-lg shadow">
        <h1 class="mb-6 text-2xl font-bold text-center">Admin Login</h1>

        @if ($errors->any())
            <div class="mb-4 text-sm text-center text-emerald -600">
                @foreach ($errors->all() as $error)
                    <p>! {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form class="space-y-6" action="/login" method="post">
            @csrf

            <div class="mb-4">
                <label class="block mb-1 text-sm font-medium">Email</label>
                <input type="email" name="email" id="email" autocomplete="email" class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:ring-emerald-600"
                    required autofocus>
            </div>

            <div class="mb-6">
                <label class="block mb-1 text-sm font-medium">Password</label>
                <input type="password" name="password" id="password" autocomplete="current-password"
                    class="w-full px-3 py-2 border rounded focus:outline-none focus:ring focus:ring-emerald-600" required>
            </div>

            <button type="submit" class="w-full py-2 font-semibold text-white bg-emerald-600 roundded hover:bg-emerald-700">
                Login
            </button>
        </form>
    </div>

</body>

</html>