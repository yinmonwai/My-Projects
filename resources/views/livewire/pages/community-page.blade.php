<div>
    <div class="w-full h-52 relative">
        @if ($this->community()?->main_image_path)
            <img class="w-full h-full object-cover" src="{{ asset('storage/' . $this->community()?->main_image_path) }}"
                 alt="image path" />
        @else
            <img class="w-full h-full object-cover" src="{{ asset('defaultImage/defaultImage.jpg') }}"
                 alt="default image" />
        @endif
        <div class="absolute left-0 top-0 bg-black opacity-50 w-full h-full"></div>
        <div class="absolute left-1/2 top-1/2  z-10 -translate-x-1/2 -translate-y-1/2">
            <h1 class="text-2xl text-white font-bold italic">Community</h1>
        </div>
        <div class="absolute right-16 top-5 z-30 text-white">
            @can('edit-settings')
                <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                        wire:click='updateMainImageModal'>
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                </button>
            @endcan
        </div>
    </div>

    <div class="w-full flex">
        <div class="w-1/2">
            <div class="mx-10 mt-10">
                @if ($this->community()?->intro_image_path)
                    <img src="{{ asset('storage/' . $this->community()?->intro_image_path) }}" alt="intro image path" />
                @else
                    <img src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="default image" />
                @endif
            </div>
        </div>
        <div class="w-1/2  ms-20">
            <div class="w-96 mt-20">
                <div class="flex justify-end items-center text-white">
                    @can('edit-settings')
                            <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                                    wire:click='updateCommunityIntroModal'>
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                            </button>
                    @endcan
                </div>
                @if ($this->community()?->community_title)
                    <h1 class="text-xl font-bold">{{ $this->community()->community_title }}</h1>
                @else
                    <h1 class="text-xl font-bold">Community title is not added</h1>
                @endif
                <div class="w-14 h-1 bg-secondary my-3"></div>
                @if ($this->community()?->community_description)
                    <p class="my-5">
                        {{ $this->community()?->community_description }}
                    </p>
                @else
                    <p class="my-5">
                        Community description is not added
                    </p>
                @endif

                <div class="mt-10">
                    <a class="uppercase font-bold" href="">learn more
                        <svg class="w-6 h-6 inline" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="flex justify-center">
        <div class="mt-3">
            <img class="w-28" src="{{ asset('assets/images/up.png') }}" alt="image" />
            <h3 class="text-xl font-bold text-center">Gallary</h3>
            <img class="w-28" src="{{ asset('assets/images/down.png') }}" alt="image" />
        </div>
    </div>

    <div>
        <div class="flex justify-end mr-20">
            @can('edit-settings')
                <button class="text-white bg-green-600 rounded-md p-2 mx-1" type="button"
                        wire:click='createCommunityGalleryModal'>
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </button>
            @endcan
        </div>

        <div class="w-[90%] mx-auto my-5">
                <div class="grid grid-cols-3 gap-3">
                @forelse ($this->communityGalleries() as $item)
                    <div class="relative">
                        <img class="w-full h-60 mb-5"
                             src="{{ asset('storage/' . $item->community_gallery_image_path) }}"
                             alt="community gallery image" />
                        <div class="w-full h-60 absolute left-0 top-0 bg-black opacity-50"></div>
                        <div class="absolute right-2 top-2">
                            <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                                    wire:click='updateCommunityGalleryModal({{ $item->id }})'>
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                     viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                            </button>
                            <button class="text-white bg-red-600 rounded-md p-2 mx-1 mt-3" type="button"
                                    wire:click='deleteGalleryImage({{ $item->id }})'>
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                     viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="mb-5">
                        <span class="text-xl">Community gallery is not added.</span>
                    </div>
                @endforelse
                </div>
        </div>
    </div>
    {{-- modal area --}}
    @include('modal.community-update-image-modal')
    @include('modal.community-update-intro-modal')
    @include('modal.community-create-gallery-modal')
    @include('modal.community-update-gallery-modal')
</div>
