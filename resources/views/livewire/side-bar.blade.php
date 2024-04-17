<div>
    @if ($sidebarStatus)
    <div
         class="overflow-y-auto overflow-x-auto fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-full max-h-full bg-sidebar-color">
        <div class="absolute left-0 top-0 p-4 w-full max-w-[400px]  bg-white">
            <div class="text-end">
                <button type="button" wire:click='closeSidebar'>
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            {{-- alert section --}}
            <div>
                <livewire:success-alert />
            </div>
            {{ $carouselId }}
            {{-- banner section title --}}
            <div>
                <h3 class="text-slat-800 font-bold text-xl py-3">Banner Section</h3>
            </div>
            <form enctype="multipart/form-data" wire:submit.prevent='updateBanner' class="border-b border-gray-600">
                @foreach ($this->carouselItems() as $item)
                    <div class="mt-3">
                        <div class="relative">

                            @if (isset($photos[$item->id]))
                                <img class="rounded-lg" src="{{ $photos[$item->id]->temporaryUrl() }}"
                                     alt="preview image" />
                            @else
                                @if ($item->banner_image_path)
                                    <img class="rounded-lg w-full" src="{{ asset('storage/' . $item->banner_image_path) }}"
                                         alt="Carousel's image {{ $item->id }}" />
                                @endif
                            @endif

                            <div
                                 class="w-14 h-14 bg-primary rounded-full border-3 border-white absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 flex justify-center items-center text-white z-10">
                                <label for="file{{ $item->id }}">
                                    <svg class="w-6 h-6 cursor-pointer" xmlns="http://www.w3.org/2000/svg"
                                         fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                    </svg>
                                </label>
                                <input class="hidden" id="file{{ $item->id }}" type="file"
                                       wire:model='photos.{{ $item->id }}' accept="image/*"
                                       wire:change='choosePhoto' />
                            </div>
                            <div class="absolute inset-0 w-full h-full bg-black opacity-50 rounded-lg"></div>
                        </div>
                        @error('photos.*')
                            <span class="text-red-600 flex justify-start mt-3">{{ $message }}</span>
                        @enderror

                        <input class="my-5 border border-gray-600 focus:border-primary focus:ring-primary rounded-md w-full py-1 px-3"
                               wire:model='bannerInformation.{{ $item->id }}'>

                    </div>
                @endforeach
                <div class="text-end mb-5">
                    <button class="bg-primary px-4 py-2 text-white rounded-lg focus:ring-primary"
                        type="submit">Save</button>
                </div>
            </form>

            {{-- introduction section title --}}
            <div>
                <h3 class="text-slat-800 font-bold text-xl py-3">Introduction Section</h3>
            </div>
             <form enctype="multipart/form-data" wire:submit.prevent='updateIntro' class="border-b border-gray-600">

                    <div class="mt-3">
                        <div class="relative">
                            @if (isset($introMainPhoto))
                                <img class="rounded-lg" src="{{ $introMainPhoto->temporaryUrl() }}"
                                     alt="preview image" />
                            @else
                                @if ($this->homeIntro()->intro_main_image_path)
                                    <img class="rounded-lg w-full" src="{{ asset('storage/' . $this->homeIntro()->intro_main_image_path) }}"
                                         alt="Carousel's image {{ $this->homeIntro()->id }}" />
                                @endif
                            @endif

                            <div
                                 class="w-14 h-14 bg-primary rounded-full border-3 border-white absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 flex justify-center items-center text-white z-10">
                                <label for="introMainImageFile{{ $this->homeIntro()->id }}">
                                    <svg class="w-6 h-6 cursor-pointer" xmlns="http://www.w3.org/2000/svg"
                                         fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                    </svg>
                                </label>
                                <input class="hidden" id="introMainImageFile{{ $this->homeIntro()->id }}" type="file"
                                       wire:model='introMainPhoto' accept="image/*"
                                       wire:change='chooseIntroMainImage' />
                            </div>
                            <div class="absolute inset-0 w-full h-full bg-black opacity-50 rounded-lg"></div>
                        </div>
                        @error('introMainPhoto')
                            <span class="text-red-600 flex justify-start mt-3">{{ $message }}</span>
                        @enderror

                        <input class="my-5 border border-gray-600 focus:border-primary focus:ring-primary rounded-md w-full py-1 px-3"
                               wire:model='introTitle'>
                        <textarea wire:model='introDescription' cols="30" rows="7" class="my-5 border border-gray-600 focus:border-primary focus:ring-primary rounded-md w-full p-3"></textarea>

                    </div>
                <div class="text-end mb-5">
                    <button class="bg-primary px-4 py-2 text-white rounded-lg focus:ring-primary"
                        type="submit">Save</button>
                </div>
            </form>

            {{-- introduction objective  --}}
            <form enctype="multipart/form-data" wire:submit.prevent='updateObjective' class="border-b border-gray-600">
                @foreach ($this->companyObjective() as $item)
                    <div class="mt-3">
                        <div class="relative">
                            @if (isset($objectivePhotos[$item->id]))
                                <img class="rounded-lg" src="{{ $objectivePhotos[$item->id]->temporaryUrl() }}"
                                     alt="preview image" />
                            @else
                                @if ($item->company_obj_image_path)
                                    <img class="rounded-lg w-full" src="{{ asset('storage/' . $item->company_obj_image_path) }}"
                                         alt="Carousel's image {{ $item->id }}" />
                                @endif
                            @endif

                            <div
                                 class="w-14 h-14 bg-primary rounded-full border-3 border-white absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 flex justify-center items-center text-white z-10">
                                <label for="companyObjective{{ $item->id }}">
                                    <svg class="w-6 h-6 cursor-pointer" xmlns="http://www.w3.org/2000/svg"
                                         fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                    </svg>
                                </label>
                                <input class="hidden" id="companyObjective{{ $item->id }}" type="file"
                                       wire:model='objectivePhotos.{{ $item->id }}' accept="image/*"
                                       wire:change='chooseObjectivePhoto' />
                            </div>
                            <div class="absolute inset-0 w-full h-full bg-black opacity-50 rounded-lg"></div>
                        </div>
                        @error('objectivePhotos.*')
                            <span class="text-red-600 flex justify-start mt-3">{{ $message }}</span>
                        @enderror

                        <input class="my-5 border border-gray-600 focus:border-primary focus:ring-primary rounded-md w-full py-1 px-3"
                               wire:model='objectivesDes.{{ $item->id }}'>

                    </div>
                @endforeach
                <div class="text-end mb-5">
                    <button class="bg-primary px-4 py-2 text-white rounded-lg focus:ring-primary"
                        type="submit">Save</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
