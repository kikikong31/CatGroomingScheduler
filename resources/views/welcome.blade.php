<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Purr With Kiki - Cat Grooming Scheduler</title>

        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.bunny.net/css?family=figtree:400,600,800&display=swap" rel="stylesheet" />

        <style>
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-fade-in { animation: fadeIn 1.5s ease-out forwards; }
            .animate-delay-500 { animation-delay: 0.5s; opacity: 0; animation-fill-mode: forwards; }

            .bg-layer {
                background-image: url('{{ asset('images/home-bg.jpg') }}');
                background-repeat: no-repeat;
                background-position: center center;
                background-size: 70% auto;
            }
        </style>
    </head>
    <body class="antialiased">
        <div class="fixed inset-0 bg-[#FDFBF7]"></div>

        <div class="fixed inset-0 bg-layer blur-sm opacity-60 z-0 transform scale-90"></div>
        <div class="relative z-10 flex flex-col items-center justify-center min-h-screen px-4 text-center">
            <div class="bg-white/80 backdrop-blur-md p-8 md:p-12 rounded-3xl shadow-2xl border-4 border-[#5CA4C9] animate-fade-in max-w-2xl w-full">
                <h1 class="text-4xl md:text-6xl font-extrabold text-[#5CA4C9] mb-4 drop-shadow-sm font-[Figtree] leading-tight">
                    Welcome to <br/>
                    <span class="text-[#3E8EAE]">Purr With Kiki</span>
                </h1>
                <p class="text-gray-600 text-lg md:text-xl font-semibold mb-8">
                    The heavy breathing spa experience your cat deserves.
                </p>

                <div class="flex flex-col md:flex-row gap-4 justify-center items-center animate-fade-in animate-delay-500">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" 
                               class="px-8 py-3 bg-[#5CA4C9] hover:bg-[#3E8EAE] text-white text-lg font-bold rounded-full shadow-lg transform hover:scale-105 transition duration-300 w-full md:w-auto">
                                Go to Dashboard 🚀
                            </a>
                        @else
                            <a href="{{ route('login') }}" 
                               class="px-8 py-3 bg-white text-[#5CA4C9] border-2 border-[#5CA4C9] hover:bg-[#5CA4C9] hover:text-white text-lg font-bold rounded-full shadow-md transform hover:scale-105 transition duration-300 w-full md:w-auto">
                                Log in
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" 
                                   class="px-8 py-3 bg-[#5CA4C9] hover:bg-[#3E8EAE] text-white text-lg font-bold rounded-full shadow-lg transform hover:scale-105 transition duration-300 w-full md:w-auto">
                                    Register Now
                                </a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>

        </div>

        <div class="absolute bottom-4 w-full text-center z-20">
            <p class="text-[#3E8EAE] font-bold text-sm bg-white/60 inline-block px-4 py-1 rounded-full backdrop-blur-sm">
                &copy; 2025 Purr With Kiki. Making cats happy.
            </p>
        </div>

    </body>
</html>
