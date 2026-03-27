<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page Not Found - Seremala Hodari</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center text-center px-4">
    <div class="max-w-xl">
        <div class="text-9xl font-extrabold text-gray-200 mb-4">404</div>
        <h1 class="text-4xl font-bold text-gray-800 mb-4">Oops! We can't find that furniture.</h1>
        <p class="text-gray-500 text-lg mb-8">
            The page you are looking for might have been moved or doesn't exist. 
            Why not check our latest collection?
        </p>
        <a href="{{ url('/') }}" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-700 transition shadow-lg">
            Return to Homepage
        </a>
    </div>
</body>
</html>