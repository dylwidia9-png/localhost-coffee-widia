<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Auth - Localhost Coffee</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#faf7f2]">
    <div class="min-h-screen flex flex-col justify-center items-center">
        <div class="w-full sm:max-w-md bg-white p-6 shadow-md rounded-lg">
            {{ $slot }}
        </div>
    </div>
</body>
</html>