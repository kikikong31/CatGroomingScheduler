<x-app-layout>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    
    <style>
        .flatpickr-day.selected, .flatpickr-day.startRange, .flatpickr-day.endRange, .flatpickr-day.selected.inRange, .flatpickr-day.startRange.inRange, .flatpickr-day.endRange.inRange, .flatpickr-day.selected:focus, .flatpickr-day.startRange:focus, .flatpickr-day.endRange:focus, .flatpickr-day.selected:hover, .flatpickr-day.startRange:hover, .flatpickr-day.endRange:hover, .flatpickr-day.selected.prevMonthDay, .flatpickr-day.startRange.prevMonthDay, .flatpickr-day.endRange.prevMonthDay, .flatpickr-day.selected.nextMonthDay, .flatpickr-day.startRange.nextMonthDay, .flatpickr-day.endRange.nextMonthDay {
            background: #5CA4C9;
            border-color: #5CA4C9;
        }
    </style>

    <x-slot name="header">
        <h2 class="font-extrabold text-3xl text-[#5CA4C9] leading-tight">
            {{ __('Book a Spa Day') }} 🛁
        </h2>
    </x-slot>

    <div class="py-12 min-h-screen" style="background-color: #FDFBF7;">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border-l-8 border-red-400 p-4 rounded-r-lg shadow-sm">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm leading-5 font-medium text-red-800">
                                Whoops! There were some problems with your input.
                            </h3>
                            <div class="mt-2 text-sm leading-5 text-red-700">
                                <ul class="list-disc pl-5 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-[2.5rem] shadow-xl overflow-hidden border-8 border-white">
                
                <div class="bg-[#5CA4C9]/10 p-8 text-center border-b-2 border-[#5CA4C9]/20">
                    <h3 class="text-xl text-gray-600 font-medium">
                        Let's verify your appointment details
                    </h3>
                </div>

                <div class="p-8 md:p-12">
                    <form method="POST" action="{{ route('appointments.store') }}" class="space-y-8">
                        @csrf

                        <div>
                            <label class="block font-bold text-[#5CA4C9] text-xl mb-3 pl-2">
                                1. Who is the lucky pet? 🐾
                            </label>
                            <div class="relative">
                                <select name="pet_id" class="block w-full bg-[#FDFBF7] border-2 border-[#5CA4C9]/50 text-gray-700 py-4 px-4 pr-8 rounded-2xl leading-tight focus:outline-none focus:bg-white focus:border-[#5CA4C9] focus:ring-4 focus:ring-[#5CA4C9]/20 transition text-lg appearance-none">
                                    @foreach($pets as $pet)
                                        <option value="{{ $pet->id }}">{{ $pet->name }} ({{ ucfirst($pet->type) }})</option>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-[#5CA4C9]">
                                    <svg class="fill-current h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                                </div>
                            </div>
                            @if($pets->isEmpty())
                                <p class="mt-2 text-red-500 text-sm pl-2">
                                    You don't have any pets yet! <a href="{{ route('pets.create') }}" class="underline font-bold hover:text-red-700">Add one first.</a>
                                </p>
                            @endif
                        </div>

                        <div>
                            <label class="block font-bold text-[#5CA4C9] text-xl mb-3 pl-2">
                                2. Choose a Service ✂️
                            </label>
                            <div class="relative">
                                <select name="grooming_service_id" class="block w-full bg-[#FDFBF7] border-2 border-[#5CA4C9]/50 text-gray-700 py-4 px-4 pr-8 rounded-2xl leading-tight focus:outline-none focus:bg-white focus:border-[#5CA4C9] focus:ring-4 focus:ring-[#5CA4C9]/20 transition text-lg appearance-none">
                                    @foreach($services as $service)
                                        <option value="{{ $service->id }}">
                                            {{ $service->name }} - ${{ $service->price }} ({{ $service->duration }} mins)
                                        </option>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-[#5CA4C9]">
                                    <svg class="fill-current h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-[#5CA4C9] text-xl mb-3 pl-2">
                                3. Select Groomer (Optional) 👤
                            </label>
                            <div class="relative">
                                <select name="staff_id" class="block w-full bg-[#FDFBF7] border-2 border-[#5CA4C9]/50 text-gray-700 py-4 px-4 pr-8 rounded-2xl leading-tight focus:outline-none focus:bg-white focus:border-[#5CA4C9] focus:ring-4 focus:ring-[#5CA4C9]/20 transition text-lg appearance-none">
                                    <option value="">✨ Any available expert (Fastest)</option>
                                    @foreach($staffMembers as $staff)
                                        <option value="{{ $staff->id }}">
                                            {{ $staff->user->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-[#5CA4C9]">
                                    <svg class="fill-current h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-[#5CA4C9] text-xl mb-3 pl-2">
                                4. Pick a Date & Time 📅
                            </label>
                            <input type="text" id="datepicker" name="start_time" 
                                class="block w-full bg-[#FDFBF7] border-2 border-[#5CA4C9]/50 text-gray-700 py-4 px-4 rounded-2xl leading-tight focus:outline-none focus:bg-white focus:border-[#5CA4C9] focus:ring-4 focus:ring-[#5CA4C9]/20 transition text-lg placeholder-gray-400"
                                placeholder="Click to open calendar..." required>
                        </div>

                        <div class="pt-6">
                            <button type="submit" 
                                class="w-full bg-[#5CA4C9] hover:bg-[#3E8EAE] text-white text-xl font-bold py-5 rounded-full shadow-lg hover:shadow-xl hover:scale-[1.02] transition transform duration-300 flex items-center justify-center">
                                <span>Confirm Booking</span>
                                <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr("#datepicker", {
            enableTime: true,
            dateFormat: "Y-m-d H:i",
            minDate: "today",
            time_24hr: true,
            altInput: true,
            altFormat: "F j, Y at H:i",
            disableMobile: "true", // 强制在手机上也使用这个漂亮的日历，而不是原生丑日历
        });
    </script>
</x-app-layout>
