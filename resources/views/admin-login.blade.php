<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-sm">
        <h2 class="text-2xl text-center text-gray-800 mb-6">Admin Login</h2>
        <form action="admin-login" method="post" class="space-y-4">
            @csrf
            <div>
                @if (session('message'))
                <div class="text-red-500">
                    {{ session('message') }}
                </div>
                @endif
                <label for="email" class="text-gray-600 mb-1">Admin Email</label>
                <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:outline-none" placeholder="Enter Username/Email" name="email" id="email">
                @error('email')
                <div class="text-red-500">{{$message}}</div>
                @enderror
            </div>
            <div>
                <label for="password" class="text-gray-600 mb-1">Password</label>
                <input type="password" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:outline-none" placeholder="Password" name="password" id="password">
                @error('password')
                <div class="text-red-500">{{$message}}</div>
                @enderror
            </div>
            <button type="submit" class="w-full bg-blue-500 round-xl px-4 py-2 text-white border rounded">Login</button>
        </form>
    </div>
</body>

</html>