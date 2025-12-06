<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Access Denied</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
</head>
<body class="antialiased" style="background-color: #FDFBF7;">
    <div class="min-h-screen flex flex-col items-center justify-center p-4">
        <div class="bg-white rounded-[2.5rem] shadow-2xl p-10 max-w-lg text-center border-4 border-white relative overflow-hidden">

            <div class="absolute top-0 right-0 -mr-10 -mt-10 w-40 h-40 bg-[#5CA4C9]/10 rounded-full blur-2xl"></div>

            <div class="text-6xl mb-6">🙀</div>

            <h1 class="text-4xl font-extrabold text-[#5CA4C9] mb-4">
                Oops! Access Denied
            </h1>

            <p class="text-gray-500 text-lg mb-8">
                Sorry, this area is restricted to authorized staff only.<br>
                Your cat wouldn't want you to be here either!
            </p>

            <a href="{{ url('/') }}" 
               class="inline-block px-8 py-3 bg-[#5CA4C9] text-white font-bold rounded-full shadow-lg hover:bg-[#3E8EAE] transition transform hover:scale-105">
                Return to Safety 🏠
            </a>

            <div class="mt-8 text-sm text-gray-400">
                Error Code: 403 | Forbidden
            </div>
        </div>
    </div>
</body>
</html>
