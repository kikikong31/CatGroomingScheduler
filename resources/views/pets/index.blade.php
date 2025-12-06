<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-3xl text-[#5CA4C9] leading-tight">
                {{ __('My Furry Friends') }} 🐾
            </h2>
            <a href="{{ route('pets.create') }}" class="px-6 py-3 bg-[#5CA4C9] text-white font-bold rounded-full shadow-md hover:bg-[#3E8EAE] hover:scale-105 transition transform duration-300 text-lg flex items-center border-2 border-[#5CA4C9]">
                <span class="mr-2 text-2xl">+</span> Add New Pet
            </a>
        </div>
    </x-slot>

    <div class="py-12 min-h-screen" style="background-color: #FDFBF7;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-8 bg-white border-l-8 border-[#5CA4C9] text-gray-700 p-6 rounded-r-lg shadow-md">
                    <p class="font-bold text-xl text-[#5CA4C9]">Success!</p>
                    <p class="text-lg">{{ session('success') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($pets as $pet)
                    <div class="bg-white rounded-[2rem] shadow-xl overflow-hidden border-4 border-white hover:border-[#5CA4C9]/30 transition duration-300 flex flex-col transform hover:-translate-y-2">
                        
                        <div class="h-64 w-full bg-gray-50 relative group flex items-center justify-center overflow-hidden">
                            @if ($pet->image)
                                <img src="{{ asset('storage/' . $pet->image) }}" alt="{{ $pet->name }}" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                            @else
                                <div class="text-[#5CA4C9]/20">
                                    <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-5.5-2.5l7.51-3.49L17.5 6.5 9.99 9.99 6.5 17.5zm5.5-6.6c.61 0 1.1.49 1.1 1.1s-.49 1.1-1.1 1.1-1.1-.49-1.1-1.1.49-1.1 1.1-1.1z"/>
                                    </svg>
                                </div>
                            @endif
                            
                            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-4 py-1 rounded-full text-[#3E8EAE] font-extrabold shadow-sm text-sm uppercase tracking-wide">
                                {{ ucfirst($pet->type) }}
                            </div>
                        </div>

                        <div class="p-6 flex-grow flex flex-col justify-between">
                            <div class="text-center">
                                <h3 class="text-3xl font-extrabold text-[#5CA4C9] mb-2">{{ $pet->name }}</h3>
                                <p class="text-gray-500 text-xl font-medium">
                                    {{ $pet->age }} years old
                                </p>
                            </div>

                            <div class="mt-8 flex gap-4 justify-center">
                                <a href="{{ route('pets.edit', $pet) }}" class="flex-1 text-center px-4 py-3 bg-[#FDFBF7] text-[#5CA4C9] border-2 border-[#5CA4C9] font-bold rounded-xl hover:bg-[#5CA4C9] hover:text-white transition text-lg">
                                    Edit
                                </a>
                                
                                <form action="{{ route('pets.destroy', $pet) }}" method="POST" class="flex-1" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full px-4 py-3 bg-red-50 text-red-500 border-2 border-red-100 font-bold rounded-xl hover:bg-red-500 hover:text-white hover:border-red-500 transition text-lg">
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
