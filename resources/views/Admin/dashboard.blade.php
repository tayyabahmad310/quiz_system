<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    @vite('resources/css/app.css')
</head>

<body>
    <nav class="bg-white shadow-md px-7 py-6">
        <div class="flex justify-between items-center">
            <div>
                Quiz System
            </div>
            <div class="space-x-4">
                <a href="" class="text-gray-700 hover:text-blue-500">Categories</a>
                <a href="" class="text-gray-700 hover:text-blue-500">Quiz</a>
                <a href="" class="text-gray-700 hover:text-blue-500">Welcome <strong>{{ $name }}</strong></a>
            </div>
        </div>
    </nav>
</body>

</html>