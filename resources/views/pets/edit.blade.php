<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-3xl text-[#5CA4C9] leading-tight">
            {{ __('Edit Pet Profile') }} ✏️
        </h2>
    </x-slot>

    <div class="py-12 min-h-screen" style="background-color: #FDFBF7;">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border-l-8 border-red-400 p-4 rounded-r-lg shadow-sm">
                    <div class="flex">
                        <svg class="h-6 w-6 text-red-400 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <h3 class="text-red-800 font-bold">Please check your inputs:</h3>
                            <ul class="list-disc list-inside text-red-700 mt-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-[2.5rem] shadow-xl overflow-hidden border-4 border-white">
                
                <div class="bg-[#5CA4C9]/10 p-6 border-b border-[#5CA4C9]/10 text-center">
                    <p class="text-[#5CA4C9] font-bold uppercase tracking-widest text-sm">
                        Updating {{ $pet->name }}'s Info
                    </p>
                </div>

                <div class="p-8 md:p-10">
                    <form method="POST" action="{{ route('pets.update', $pet) }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="name" class="block font-bold text-[#5CA4C9] text-lg mb-2 pl-2">
                                Cat's Name
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name', $pet->name) }}"
                                class="block w-full bg-[#FDFBF7] border-2 border-[#5CA4C9]/30 text-gray-700 py-3 px-4 rounded-xl leading-tight focus:outline-none focus:bg-white focus:border-[#5CA4C9] focus:ring-4 focus:ring-[#5CA4C9]/20 transition text-lg placeholder-gray-400"
                                required>
                        </div>

                        <div>
                            <label for="type" class="block font-bold text-[#5CA4C9] text-lg mb-2 pl-2">
                                Cat Breed
                            </label>
                            <div class="relative">
                                <select name="type" id="type"
                                    class="block w-full bg-[#FDFBF7] border-2 border-[#5CA4C9]/30 text-gray-700 py-3 px-4 pr-8 rounded-xl leading-tight focus:outline-none focus:bg-white focus:border-[#5CA4C9] focus:ring-4 focus:ring-[#5CA4C9]/20 transition text-lg appearance-none">
                                    <option value="British Shorthair" {{ $pet->type == 'British Shorthair' ? 'selected' : '' }}>🇬🇧 British Shorthair</option>
                                    <option value="American Shorthair" {{ $pet->type == 'American Shorthair' ? 'selected' : '' }}>🇺🇸 American Shorthair</option>
                                    <option value="Persian" {{ $pet->type == 'Persian' ? 'selected' : '' }}>👑 Persian</option>
                                    <option value="Siamese" {{ $pet->type == 'Siamese' ? 'selected' : '' }}>🇹🇭 Siamese</option>
                                    <option value="Maine Coon" {{ $pet->type == 'Maine Coon' ? 'selected' : '' }}>🦁 Maine Coon</option>
                                    <option value="Ragdoll" {{ $pet->type == 'Ragdoll' ? 'selected' : '' }}>🧸 Ragdoll</option>
                                    <option value="Sphynx" {{ $pet->type == 'Sphynx' ? 'selected' : '' }}>👽 Sphynx</option>
                                    <option value="Orange Tabby" {{ $pet->type == 'Orange Tabby' ? 'selected' : '' }}>🍊 Orange Tabby</option>
                                    <option value="Tuxedo" {{ $pet->type == 'Tuxedo' ? 'selected' : '' }}>🤵 Tuxedo</option>
                                    <option value="Mixed/Other" {{ $pet->type == 'Mixed/Other' ? 'selected' : '' }}>✨ Mixed / Other</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-[#5CA4C9]">
                                    <svg class="fill-current h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="age" class="block font-bold text-[#5CA4C9] text-lg mb-2 pl-2">
                                Age (Years)
                            </label>
                            <input type="number" name="age" id="age" value="{{ old('age', $pet->age) }}" min="0"
                                class="block w-full bg-[#FDFBF7] border-2 border-[#5CA4C9]/30 text-gray-700 py-3 px-4 rounded-xl leading-tight focus:outline-none focus:bg-white focus:border-[#5CA4C9] focus:ring-4 focus:ring-[#5CA4C9]/20 transition text-lg placeholder-gray-400"
                                required>
                        </div>

                        <div>
                            <label for="image" class="block font-bold text-[#5CA4C9] text-lg mb-2 pl-2">
                                Update Photo 📸
                            </label>
                            
                            @if($pet->image)
                                <div class="mb-4 flex items-center p-4 bg-[#FDFBF7] rounded-xl border border-[#5CA4C9]/20">
                                    <img src="{{ asset('storage/' . $pet->image) }}" class="w-20 h-20 rounded-lg object-cover border-2 border-white shadow-sm mr-4">
                                    <span class="text-sm text-gray-500 italic">Current photo will be kept if you don't upload a new one.</span>
                                </div>
                            @endif

                            <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-[#5CA4C9]/30 border-dashed rounded-xl hover:bg-[#FDFBF7] transition cursor-pointer group relative">
                                <div class="space-y-1 text-center">
                                    <input type="file" name="image" id="image" class="block w-full text-sm text-gray-500
                                        file:mr-4 file:py-2 file:px-4
                                        file:rounded-full file:border-0
                                        file:text-sm file:font-bold
                                        file:bg-[#5CA4C9] file:text-white
                                        hover:file:bg-[#3E8EAE]
                                        cursor-pointer
                                    "/>
                                    <p class="text-xs text-gray-400 mt-2">Leave empty to keep current photo</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-4 pt-4">
                            <a href="{{ route('pets.index') }}" class="flex-1 text-center py-4 bg-gray-100 text-gray-600 font-bold rounded-full hover:bg-gray-200 transition text-lg">
                                Cancel
                            </a>
                            <button type="submit" 
                                class="flex-[2] bg-[#5CA4C9] hover:bg-[#3E8EAE] text-white text-xl font-bold py-4 rounded-full shadow-lg hover:shadow-xl hover:scale-[1.02] transition transform duration-300 flex items-center justify-center">
                                <span>Save Changes</span>
                                <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
