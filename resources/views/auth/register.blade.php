<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center pt-6 sm:pt-0" style="background-color: #FDFBF7;">
        
        <div class="mb-8 text-center">
            <a href="/" class="flex flex-col items-center group">
                <div class="text-7xl mb-4 drop-shadow-md transform group-hover:rotate-12 transition duration-300">🐱</div>
                <h1 class="text-4xl font-extrabold text-[#5CA4C9] tracking-tight drop-shadow-sm">
                    Join the Clowder
                </h1>
                <p class="text-[#3E8EAE] font-medium text-lg mt-2 opacity-80">
                    Create your account & spoil your cat.
                </p>
            </a>
        </div>

        <div class="w-full sm:max-w-md px-6">
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block font-bold text-[#5CA4C9] text-sm mb-2 pl-4">Full Name</label>
                    <input id="name" 
                           class="block w-full bg-white border-2 border-[#5CA4C9]/20 text-gray-700 py-3 px-6 rounded-full text-lg shadow-sm placeholder-gray-400 focus:outline-none focus:border-[#5CA4C9] focus:ring-4 focus:ring-[#5CA4C9]/10 transition duration-200" 
                           type="text" 
                           name="name" 
                           :value="old('name')" 
                           placeholder="Your Name" 
                           required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-center text-red-500 font-bold" />
                </div>

                <div>
                    <label for="email" class="block font-bold text-[#5CA4C9] text-sm mb-2 pl-4">Email Address</label>
                    <input id="email" 
                           class="block w-full bg-white border-2 border-[#5CA4C9]/20 text-gray-700 py-3 px-6 rounded-full text-lg shadow-sm placeholder-gray-400 focus:outline-none focus:border-[#5CA4C9] focus:ring-4 focus:ring-[#5CA4C9]/10 transition duration-200" 
                           type="email" 
                           name="email" 
                           :value="old('email')" 
                           placeholder="name@example.com" 
                           required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-center text-red-500 font-bold" />
                </div>

                <div>
                    <label for="password" class="block font-bold text-[#5CA4C9] text-sm mb-2 pl-4">Password</label>
                    <input id="password" 
                           class="block w-full bg-white border-2 border-[#5CA4C9]/20 text-gray-700 py-3 px-6 rounded-full text-lg shadow-sm placeholder-gray-400 focus:outline-none focus:border-[#5CA4C9] focus:ring-4 focus:ring-[#5CA4C9]/10 transition duration-200" 
                           type="password" 
                           name="password" 
                           placeholder="Create a password" 
                           required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-center text-red-500 font-bold" />
                </div>

                <div>
                    <label for="password_confirmation" class="block font-bold text-[#5CA4C9] text-sm mb-2 pl-4">Confirm Password</label>
                    <input id="password_confirmation" 
                           class="block w-full bg-white border-2 border-[#5CA4C9]/20 text-gray-700 py-3 px-6 rounded-full text-lg shadow-sm placeholder-gray-400 focus:outline-none focus:border-[#5CA4C9] focus:ring-4 focus:ring-[#5CA4C9]/10 transition duration-200" 
                           type="password" 
                           name="password_confirmation" 
                           placeholder="Repeat password" 
                           required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-center text-red-500 font-bold" />
                </div>

                <button class="w-full bg-[#5CA4C9] hover:bg-[#3E8EAE] text-white text-xl font-extrabold py-3 rounded-full shadow-lg hover:shadow-xl transform hover:scale-[1.02] transition duration-300 mt-6">
                    Create Account ✨
                </button>

                <div class="text-center mt-6">
                    <p class="text-gray-500 font-medium">
                        Already have an account?
                        <a href="{{ route('login') }}" class="ml-1 text-[#5CA4C9] font-bold hover:underline text-lg">
                            Log in
                        </a>
                    </p>
                </div>
            </form>
        </div>
        
        <div class="mt-12 text-[#5CA4C9]/40 font-bold text-xs tracking-widest uppercase">
            &copy; {{ date('Y') }} Purr With Kiki
        </div>
    </div>
</x-guest-layout>
