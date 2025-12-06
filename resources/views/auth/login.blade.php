<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center pt-6 sm:pt-0" style="background-color: #FDFBF7;">
        
        <div class="mb-10 text-center">
            <a href="/" class="flex flex-col items-center group">
                <div class="text-7xl mb-4 drop-shadow-md transform group-hover:scale-110 transition duration-300">🐱</div>
                <h1 class="text-4xl font-extrabold text-[#5CA4C9] tracking-tight drop-shadow-sm">
                    Purr With Kiki
                </h1>
                <p class="text-[#3E8EAE] font-medium text-lg mt-2 opacity-80">
                    Where cats rule.
                </p>
            </a>
        </div>

        <div class="w-full sm:max-w-md px-4">
            
            <x-auth-session-status class="mb-4 text-center" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block font-bold text-[#5CA4C9] text-sm mb-2 pl-4">Email Address</label>
                    <input id="email" 
                           class="block w-full bg-white border-2 border-[#5CA4C9]/20 text-gray-700 py-3 px-6 rounded-full text-lg shadow-sm placeholder-gray-400 focus:outline-none focus:border-[#5CA4C9] focus:ring-4 focus:ring-[#5CA4C9]/10 transition duration-200" 
                           type="email" 
                           name="email" 
                           :value="old('email')" 
                           placeholder="Enter your email" 
                           required autofocus />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-center text-red-500 font-bold" />
                </div>

                <div>
                    <label for="password" class="block font-bold text-[#5CA4C9] text-sm mb-2 pl-4">Password</label>
                    <input id="password" 
                           class="block w-full bg-white border-2 border-[#5CA4C9]/20 text-gray-700 py-3 px-6 rounded-full text-lg shadow-sm placeholder-gray-400 focus:outline-none focus:border-[#5CA4C9] focus:ring-4 focus:ring-[#5CA4C9]/10 transition duration-200" 
                           type="password" 
                           name="password" 
                           placeholder="Enter your password" 
                           required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-center text-red-500 font-bold" />
                </div>

                <div class="flex items-center justify-between px-4">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#5CA4C9] shadow-sm focus:ring-[#5CA4C9]" name="remember">
                        <span class="ml-2 text-sm text-gray-600 font-bold">Remember me</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm text-[#5CA4C9] font-bold hover:underline" href="{{ route('password.request') }}">
                            Forgot Password?
                        </a>
                    @endif
                </div>

                <button class="w-full bg-[#5CA4C9] hover:bg-[#3E8EAE] text-white text-xl font-extrabold py-3 rounded-full shadow-lg hover:shadow-xl transform hover:scale-[1.02] transition duration-300 mt-4">
                    Log In
                </button>
                
                <div class="text-center mt-8">
                    <a href="{{ route('register') }}" class="text-[#5CA4C9] font-bold hover:underline">
                        ✨ New here? Create an Account
                    </a>
                </div>
            </form>
        </div>
        
        <div class="mt-12 text-[#5CA4C9]/40 font-bold text-xs">
            &copy; {{ date('Y') }} Purr With Kiki.
        </div>
    </div>
</x-guest-layout>
