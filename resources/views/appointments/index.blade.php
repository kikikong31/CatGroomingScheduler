<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-3xl text-[#5CA4C9] leading-tight">
                {{ __('My Appointments') }} 📅
            </h2>
            
            <a href="{{ route('appointments.create') }}" class="px-6 py-3 bg-[#5CA4C9] text-white font-bold rounded-full shadow-md hover:bg-[#3E8EAE] hover:scale-105 transition transform duration-300 text-lg flex items-center border-2 border-[#5CA4C9]">
                <span class="mr-2 text-2xl">+</span> New Booking
            </a>
        </div>
    </x-slot>

    <div class="py-12 min-h-screen" style="background-color: #FDFBF7;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-8 bg-white border-l-8 border-[#5CA4C9] text-gray-700 p-6 rounded-r-2xl shadow-md animate-bounce-short">
                    <p class="font-bold text-xl text-[#5CA4C9]">Success!</p>
                    <p class="text-lg">{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white rounded-[2.5rem] shadow-xl overflow-hidden border-4 border-white">
                
                <div class="bg-[#5CA4C9]/10 p-6 border-b border-[#5CA4C9]/10">
                    <p class="text-[#5CA4C9] font-bold text-center uppercase tracking-widest text-sm">
                        Upcoming Spa Sessions
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-[#FDFBF7]">
                            <tr>
                                <th class="px-6 py-5 text-left text-sm font-extrabold text-[#5CA4C9] uppercase tracking-wider">Date & Time</th>
                                <th class="px-6 py-5 text-left text-sm font-extrabold text-[#5CA4C9] uppercase tracking-wider">Pet</th>
                                <th class="px-6 py-5 text-left text-sm font-extrabold text-[#5CA4C9] uppercase tracking-wider">Service</th>
                                <th class="px-6 py-5 text-left text-sm font-extrabold text-[#5CA4C9] uppercase tracking-wider">Groomer</th>
                                <th class="px-6 py-5 text-left text-sm font-extrabold text-[#5CA4C9] uppercase tracking-wider">Status</th>
                                <th class="px-6 py-5 text-left text-sm font-extrabold text-[#5CA4C9] uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($appointments as $apt)
                            <tr class="hover:bg-[#FDFBF7]/50 transition duration-200">
                                <td class="px-6 py-6 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="bg-[#5CA4C9]/20 p-2 rounded-lg mr-3 text-[#5CA4C9]">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                        <span class="text-gray-700 font-bold text-lg">
                                            {{ \Carbon\Carbon::parse($apt->start_time)->format('M d, H:i') }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-6 py-6 whitespace-nowrap">
                                    <span class="px-4 py-2 inline-flex text-sm leading-5 font-bold rounded-full bg-orange-50 text-orange-600 border border-orange-100">
                                        🐾 {{ $apt->pet->name }}
                                    </span>
                                </td>

                                <td class="px-6 py-6 whitespace-nowrap text-sm text-gray-600 font-medium">
                                    {{ $apt->groomingService->name }}
                                </td>

                                <td class="px-6 py-6 whitespace-nowrap text-sm text-gray-500">
                                    @if($apt->staff)
                                        <span class="text-[#5CA4C9] font-bold">{{ $apt->staff->user->name }}</span>
                                    @else
                                        <span class="text-gray-400 italic text-xs">Any Available</span>
                                    @endif
                                </td>

                                <td class="px-6 py-6 whitespace-nowrap">
                                    @if($apt->status === 'booked')
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-100 text-green-800 border border-green-200">
                                            ✅ Booked
                                        </span>
                                    @else
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-gray-100 text-gray-800 border border-gray-200">
                                            {{ $apt->status }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-6 whitespace-nowrap text-sm font-medium">
                                    @if($apt->status === 'booked')
                                        <form action="{{ route('appointments.destroy', $apt) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this spa day?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:text-red-600 font-bold hover:underline flex items-center transition">
                                                Cancel
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-300 cursor-not-allowed">Closed</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="bg-[#FDFBF7] p-6 rounded-full mb-4">
                                            <svg class="w-16 h-16 text-[#5CA4C9]/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        </div>
                                        <p class="text-gray-500 text-xl font-medium">No appointments yet.</p>
                                        <p class="text-gray-400 text-sm mt-1">Time to treat your cat to a spa day!</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
