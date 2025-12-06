<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('My Work Schedule') }} 📋
        </h2>
    </x-slot>

    <div class="py-12" style="background-color: #FDFBF7;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-3xl border-4 border-white">
                <div class="p-6">
                    @if($appointments->isEmpty())
                        <div class="text-center py-10 text-gray-500">
                            <p class="text-xl">🎉 No work today! Enjoy your free time.</p>
                        </div>
                    @else
                        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                            @foreach($appointments as $apt)
                                <div class="bg-[#F3F0E6] rounded-2xl p-6 shadow-md hover:shadow-lg transition border-l-4 border-[#5CA4C9]">
                                    <div class="flex justify-between items-start mb-4">
                                        <div class="text-lg font-bold text-[#5CA4C9]">
                                            {{ \Carbon\Carbon::parse($apt->start_time)->format('H:i') }}
                                        </div>
                                        <div class="text-sm text-gray-500 font-semibold">
                                            {{ \Carbon\Carbon::parse($apt->start_time)->format('M d') }}
                                        </div>
                                    </div>
                                    
                                    <h3 class="text-xl font-extrabold text-gray-800 mb-2">
                                        {{ $apt->groomingService->name }}
                                    </h3>
                                    
                                    <div class="space-y-2 text-sm text-gray-600">
                                        <div class="flex items-center">
                                            <span class="mr-2">🐱</span> 
                                            <span class="font-bold">{{ $apt->pet->name }}</span>
                                            <span class="text-xs ml-1">({{ $apt->pet->type }})</span>
                                        </div>
                                        <div class="flex items-center">
                                            <span class="mr-2">👤</span> 
                                            <span>Client: {{ $apt->user->name }}</span>
                                        </div>
                                    </div>

                                    <div class="mt-4 pt-4 border-t border-gray-200">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-white text-[#5CA4C9] shadow-sm">
                                            {{ ucfirst($apt->status) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
