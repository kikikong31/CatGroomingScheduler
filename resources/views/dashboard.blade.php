<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @if(Auth::user()->role === 'staff')
                {{ __('Staff Dashboard') }} 📋
            @elseif(Auth::user()->role === 'manager')
                {{ __('Manager Dashboard') }} 👔
            @else
                {{ __('Customer Dashboard') }} 🐱
            @endif
        </h2>
    </x-slot>

    <div class="py-12" style="background-color: #FDFBF7;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-lg sm:rounded-[2rem] mb-8 border-2 border-white">
                <div class="p-8">
                    <h3 class="text-3xl font-extrabold text-[#5CA4C9] mb-2">
                        Welcome back, {{ Auth::user()->name }}! 
                        @if(Auth::user()->role === 'staff') ✂️
                        @elseif(Auth::user()->role === 'manager') 💼
                        @else 🐾
                        @endif
                    </h3>
                    <p class="text-gray-500 text-lg">
                        @if(Auth::user()->role === 'staff')
                            Ready to make some cats beautiful today?
                        @elseif(Auth::user()->role === 'manager')
                            Here is the overview of your salon operations.
                        @else
                            Ready to spoil your furry friend today?
                        @endif
                    </p>
                </div>
            </div>

            @if(Auth::user()->role === 'customer')
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-gradient-to-br from-[#5CA4C9] to-[#3E8EAE] rounded-[2rem] p-8 text-white shadow-xl transform hover:scale-105 transition duration-300">
                        <div class="text-xs font-bold opacity-75 uppercase tracking-wider mb-2">Book Now</div>
                        <h4 class="text-3xl font-extrabold mb-3">New Spa Day 🛁</h4>
                        <p class="text-sm opacity-90 mb-8">Schedule a grooming session for your pet.</p>
                        <a href="{{ route('appointments.index') }}" class="inline-block bg-white text-[#3E8EAE] font-bold py-3 px-6 rounded-full shadow-md hover:bg-gray-100 transition">
                            Start Booking &rarr;
                        </a>
                    </div>

                    <div class="bg-white rounded-[2rem] p-8 shadow-lg hover:shadow-xl transition border-4 border-transparent hover:border-[#5CA4C9]/20">
                        <div class="text-[#5CA4C9] text-4xl mb-4">🐱</div>
                        <h4 class="text-2xl font-bold text-gray-800 mb-2">My Pets</h4>
                        <p class="text-gray-500 mb-6">Update profiles or add new furry friends.</p>
                        <a href="{{ route('pets.index') }}" class="text-[#5CA4C9] font-bold hover:underline text-lg">Manage Pets &rarr;</a>
                    </div>

                    <div class="bg-white rounded-[2rem] p-8 shadow-lg hover:shadow-xl transition border-4 border-transparent hover:border-[#5CA4C9]/20">
                        <div class="text-[#5CA4C9] text-4xl mb-4">📅</div>
                        <h4 class="text-2xl font-bold text-gray-800 mb-2">History</h4>
                        <p class="text-gray-500 mb-6">Check upcoming appointments and status.</p>
                        <a href="{{ route('appointments.index') }}" class="text-[#5CA4C9] font-bold hover:underline text-lg">View History &rarr;</a>
                    </div>
                </div>

            @elseif(Auth::user()->role === 'staff')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-white rounded-[2rem] p-10 shadow-lg hover:shadow-xl transition border-l-[12px] border-[#5CA4C9]">
                        <div class="text-[#5CA4C9] text-5xl mb-4">📋</div>
                        <h4 class="text-3xl font-extrabold text-gray-800 mb-4">My Schedule</h4>
                        <p class="text-gray-500 text-lg mb-8">Check your upcoming work tasks and appointments for today.</p>
                        <a href="{{ route('staff.schedule') }}" class="inline-block px-8 py-4 bg-[#5CA4C9] text-white font-bold rounded-full shadow-lg hover:bg-[#3E8EAE] transition transform hover:scale-105">
                            View Work Schedule
                        </a>
                    </div>

                    <div class="bg-white rounded-[2rem] p-10 shadow-lg hover:shadow-xl transition border-l-[12px] border-gray-300">
                        <div class="text-gray-400 text-5xl mb-4">👤</div>
                        <h4 class="text-3xl font-extrabold text-gray-800 mb-4">My Profile</h4>
                        <p class="text-gray-500 text-lg mb-8">Manage your account details and password settings.</p>
                        <a href="{{ route('profile.edit') }}" class="inline-block px-8 py-4 bg-gray-600 text-white font-bold rounded-full shadow-lg hover:bg-gray-700 transition transform hover:scale-105">
                            Edit Profile
                        </a>
                    </div>
                </div>

            @elseif(Auth::user()->role === 'manager')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-gradient-to-r from-gray-800 to-gray-700 rounded-[2rem] p-10 text-white shadow-xl hover:shadow-2xl transition">
                        <div class="text-4xl mb-4">👔</div>
                        <h4 class="text-3xl font-extrabold mb-4">Manager Dashboard</h4>
                        <p class="text-gray-300 text-lg mb-8">Full overview of all appointments, staff allocation, and business status.</p>
                        <a href="{{ route('admin.appointments') }}" class="inline-block bg-[#5CA4C9] text-white font-bold py-3 px-8 rounded-full shadow-md hover:bg-[#4a89a8] transition">
                            Go to Admin Panel &rarr;
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
