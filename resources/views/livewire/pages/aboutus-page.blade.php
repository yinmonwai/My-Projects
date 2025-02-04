<div>
    <div class="w-full h-52 relative">
        @if ($this->aboutus()?->main_image_path)
            <img class="w-full h-full object-cover" src="{{ asset('storage/' . $this->aboutus()?->main_image_path) }}"
                alt="image path" />
        @else
            <img class="w-full h-full object-cover" src="{{ asset('defaultImage/defaultImage.jpg') }}"
                alt="default image" />
        @endif
        <div class="absolute left-0 top-0 bg-black opacity-50 w-full h-full"></div>
        <div class="absolute left-1/2 top-1/2  z-10 -translate-x-1/2 -translate-y-1/2">
            <h1 class="text-2xl text-white font-bold italic font-arial">About Us</h1>
        </div>
        <div class="absolute right-16 top-5 z-30 text-white">
            @can('edit-settings')
                <div class="absolute right-16 top-5 z-30">
                    <button class="text-white bg-secondary rounded-md p-2 mx-1" wire:click='updateImageModal'>
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>
                    </button>
                </div>
            @endcan
        </div>
    </div>

    @if ($aboutusMainImageUpdateStatus)
        <div class="fixed inset-0 z-50 flex justify-center items-center bg-black bg-opacity-50">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-5">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Update Solutions Image</h3>
                    <button wire:click='closeUpdateImageModal' class="text-gray-600 hover:text-gray-800">
                        &times;
                    </button>
                </div>
                <div>
                    <div class="flex justify-center mb-4">
                        @if ($createImages)
                            <img class="rounded-lg w-full h-36 object-cover" src="{{ $createImages->temporaryUrl() }}"
                                alt="Preview Image" />
                        @elseif ($this->aboutus()?->main_image_path)
                            <img class="rounded-lg w-full h-36 object-cover"
                                src="{{ asset('storage/' . $this->aboutus()?->main_image_path) }}"
                                alt="Current Image" />
                        @else
                            <img class="rounded-lg w-full h-36 object-cover"
                                src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                        @endif
                    </div>
                    <div class="flex justify-center">
                        <input type="file" wire:model="createImages" accept="image/*" id="updateFile" class="hidden">
                        <label for="updateFile" class="cursor-pointer bg-primary text-white px-4 py-2 rounded">
                            Choose Image
                        </label>
                    </div>
                </div>
                <div class="mt-4 flex justify-end">
                    <button wire:click='updateImage' class="bg-primary text-white px-4 py-2 rounded">
                        Save
                    </button>
                </div>
            </div>
        </div>
    @endif
    <div class="max-w-6xl flex relative mx-auto">
        <div class="w-1/2 flex items-center">
            <div class="w-full py-10">

                @if ($aboutus?->intro_image_path)
                    <img src="{{ asset('storage/' . $aboutus->intro_image_path) }}" alt="intro image path"
                        class="w-full h-auto rounded-md">
                @else
                    <img src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="intro image path">
                @endif
            </div>
        </div>
        <div class="w-1/2 flex justify-end">
            <div class="w-full ml-12 mt-10">
                <h1 class="text-xl font-bold font-arial">Background and Expertise</h1>
                <div class="w-14 h-1 bg-secondary my-3"></div>
                @if (isset($aboutus) && $aboutus->company_history_description)
                    <p class="font-arial">
                        {{-- {{ $aboutus->company_history_description }} --}}
                        {!! $aboutus->company_history_description !!}
                    </p>
                @else
                    <p class="my-5 font-arial">
                        Information is not added
                    </p>
                @endif
               
            </div>
            <div class="absolute right-16 top-5 z-30 text-white">
                @can('edit-settings')
                    <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                        wire:click="openEditModal">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>
                    </button>
                @endcan
            </div>
        </div>
    </div>

    


    @if ($aboutusIntroImageUpdateStatus)
        <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-lg  max-h-[90%] overflow-y-auto rounded shadow-lg p-6">
                <h2 class="text-xl font-semibold mb-4">Update Intro Image</h2>
                <form wire:submit.prevent="updateTitleContent">
                    <div class="flex justify-center mb-4">
                        @if ($createImages)
                            <img class="rounded-lg w-full h-36 object-cover" src="{{ $createImages->temporaryUrl() }}"
                                alt="Preview Image" />
                        @elseif ($this->aboutus()?->intro_image_path)
                            <img class="rounded-lg w-full h-36 object-cover"
                                src="{{ asset('storage/' . $this->aboutus()?->intro_image_path) }}"
                                alt="Current Image" />
                        @else
                            <img class="rounded-lg w-full h-36 object-cover"
                                src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                        @endif
                    </div>
                    <div class="mb-4">
                        <label for="createImages" class="block text-gray-700 font-medium mb-2">Upload New Image
                        </label>
                        <input type="file" id="createImages" wire:model="createImages"
                            class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                        @error('createImages')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    {{-- <div class="mb-4">
                        <label for="company_history_description"
                            class="block text-gray-700 font-medium mb-2">Description</label>
                        <textarea id="company_history_description" wire:model="company_history_description"
                            class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary"
                            rows="4"></textarea>
                        @error('company_history_description')
                            <span class="text-red-600 text-sm">{{ $message }}</span>
                        @enderror
                    </div> --}}
                    <div class="trix-editor" style="list-style-type: disc; padding-left: 1.5rem;">
                        <div class="mb-4">
                            <label for="company_history_description"
                                class="block text-gray-700 font-medium mb-2">Description</label>
                            <div wire:ignore>
                                <input id="company_history_description" type="hidden" name="company_history_description"
                                    value="{{ $company_history_description }}">
                                <trix-editor input="company_history_description"></trix-editor>
                            </div>
                            @error('company_history_description')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="flex justify-end space-x-4">
                        <button type="button"
                            class="bg-gray-300 text-gray-700 px-4 py-2 rounded shadow-lg hover:bg-gray-400"
                            wire:click="closeEditModal">
                            Cancel
                        </button>
                        <button type="submit"
                            class="bg-primary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
    <script>
        document.addEventListener('trix-change', function(event) {
            @this.set('company_history_description', event.target.value);
        });
    </script> 
    <livewire:pages.our-team-page />
</div>

</div>
</div>




















{{-- <div> --}}
{{-- <div class="w-full h-52 relative">
        @if ($this->aboutus()?->main_image_path)
            <img class="w-full h-full object-cover" src="{{ asset('storage/' . $this->aboutus?->main_image_path) }}"
                 alt="image path" />
        @else
            <img class="w-full h-full object-cover" src="{{ asset('defaultImage/defaultImage.jpg') }}"
                 alt="default image" />
        @endif
        <div class="absolute left-0 top-0 bg-black opacity-50 w-full h-full"></div>
        <div class="absolute left-1/2 top-1/2  z-10 -translate-x-1/2 -translate-y-1/2">
             <h1 class="text-2xl text-white font-bold italic font-arial">About Us</h1>
        </div>
        <div class="absolute right-16 top-5 z-30 text-white">
            @can('edit-settings')
                <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                        wire:click='updateImageModal'>
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                </button>
            @endcan
        </div>
    </div> --}}
{{-- <livewire:home-our-team /> --}}
{{-- <div class="max-w-6xl flex relative mx-auto">
        <div class="w-1/2 flex items-center">
            <div class="w-full py-10">
                @if ($this->aboutus()?->intro_image_path)
                    <img src="{{ asset('storage/' . $this->aboutus()?->intro_image_path) }}" alt="intro image path" class="w-full h-auto rounded-md" />
                @else
                    <img src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="default image" />
                @endif
            </div>
        </div>
        <div class="w-1/2 flex justify-center">
            <div class="w-80 mt-20">
                <h1 class="text-xl font-bold font-arial">Background and Expertise</h1>
                <div class="w-14 h-1 bg-secondary my-3"></div>
                @if ($this->aboutus()?->company_history_description)
                    <p class="my-5 font-arial">
                        {{ $this->aboutus()?->company_history_description }}
                    </p>
                @else
                    <p class="my-5 font-arial">
                        Information is not added
                    </p>
                @endif
                <div class="mt-10">
                    <a class="uppercase font-bold font-arial" href="">learn more
                        <svg class="w-6 h-6 inline" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="absolute right-16 top-5 z-30 text-white">
            @can('edit-settings')
                <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                        wire:click='updateHistoryModal'>
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                </button>
            @endcan
        </div>
    </div>
    <livewire:pages.our-team-page /> --}}

{{-- <div class="mt-10">
        <div class="text-center font-bold text-2xl my-5">
            <h1>Our Mission</h1>
            <div class="w-full flex justify-center">
                <div class="w-14 h-1 bg-secondary my-3"></div>
            </div>
        </div>
        <div class="flex w-full justify-center">
            <div class="w-1/3 my-3 flex ms-20 relative mb-10">
                <div class="my-3 mx-3">
                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                </div>
                <div class=" w-full mx-3">
                    @if ($this->aboutus()?->title_1)
                        <h3 class="text-xl font-bold my-3">{{ $this->aboutus()?->title_1 }}</h3>
                    @else
                        <h3 class="text-xl font-bold my-3">Title 1</h3>
                    @endif

                    @if ($this->aboutus()?->description_1)
                        <p>
                            {{ $this->aboutus()?->description_1 }}
                        </p>
                    @else
                        <p>
                            Description 1
                        </p>
                    @endif
                    <div class="mt-5">
                        <a class="uppercase font-bold text-sm" href="">learn more
                            <svg class="w-6 h-6 inline" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="absolute right-16 -top-5 z-30 text-white">
                    @can('edit-settings')
                        <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                                wire:click='firstMissionModal'>
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                    @endcan
                </div>
            </div>

            <div class="w-1/3 my-3 flex ms-20 relative mb-10">
                <div class="my-3 mx-3">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15.042 21.672 13.684 16.6m0 0-2.51 2.225.569-9.47 5.227 7.917-3.286-.672Zm-7.518-.267A8.25 8.25 0 1 1 20.25 10.5M8.288 14.212A5.25 5.25 0 1 1 17.25 10.5" />
                    </svg>
                </div>
                <div class="w-full mx-3">
                    @if ($this->aboutus()?->title_2)
                        <h3 class="text-xl font-bold my-3">{{ $this->aboutus()?->title_2 }}</h3>
                    @else
                        <h3 class="text-xl font-bold my-3">Title 2</h3>
                    @endif

                    @if ($this->aboutus()?->description_2)
                        <p>
                            {{ $this->aboutus()?->description_2 }}
                        </p>
                    @else
                        <p>
                            Description 2
                        </p>
                    @endif
                    <div class="mt-5">
                        <a class="uppercase font-bold text-sm" href="">learn more
                            <svg class="w-6 h-6 inline" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="absolute right-16 -top-5 z-30 text-white">
                    @can('edit-settings')
                        <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                                wire:click='secondMissionModal'>
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                    @endcan
                </div>
            </div>
            <div class="w-1/3 my-3 flex ms-20 relative mb-10">
                <div class="my-3 mx-3">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
                    </svg>
                </div>
                <div class=" w-full mx-3">
                    @if ($this->aboutus()?->title_3)
                        <h3 class="text-xl font-bold my-3">{{ $this->aboutus()?->title_3 }}</h3>
                    @else
                        <h3 class="text-xl font-bold my-3">Title 1</h3>
                    @endif

                    @if ($this->aboutus()?->description_3)
                        <p>
                            {{ $this->aboutus()?->description_3 }}
                        </p>
                    @else
                        <p>
                            Description 3
                        </p>
                    @endif
                    <div class="mt-5">
                        <a class="uppercase font-bold text-sm" href="">learn more
                            <svg class="w-6 h-6 inline" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="absolute right-16 -top-5 z-30 text-white">
                    @can('edit-settings')
                        <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                                wire:click='thirdMissionModal'>
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                    @endcan
                </div>
            </div>
        </div>
    </div> --}}

{{-- modal area --}}
{{-- @include('modal.aboutus-update-mainImages-modal')
    @include('modal.aboutus-update-history-modal')
    @include('modal.aboutus-update-mission1-modal')
    @include('modal.aboutus-update-mission2-modal')
    @include('modal.aboutus-update-mission3-modal')
</div> --}}
