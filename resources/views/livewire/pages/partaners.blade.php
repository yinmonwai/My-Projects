<div>
    <div class="w-full h-52 relative">
        @if ($this->partanersAndAssociates()?->main_image_path)
            <img class="w-full h-full object-cover"
                 src="{{ asset('storage/' . $this->partanersAndAssociates()?->main_image_path) }}" alt="image path" />
        @else
            <img class="w-full h-full object-cover" src="{{ asset('defaultImage/defaultImage.jpg') }}"
                 alt="default image" />
        @endif
        <div class="absolute left-0 top-0 bg-black opacity-50 w-full h-full"></div>
        <div class="absolute left-1/2 top-1/2  z-10 -translate-x-1/2 -translate-y-1/2">
            <h1 class="text-2xl text-white font-bold italic">Partaners & Associates</h1>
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
    </div>

    <div class="w-[90%] mx-auto">
        <div class="my-5">
            <div class="flex justify-between w-full">
                <h3 class="text-2xl font-bold">Our Partaners</h3>
                @can('edit-settings')
                    <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button" wire:click='updateDesModal'>
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>
                    </button>
                @endcan
            </div>
            <div class="w-14 h-1 bg-secondary"></div>
        </div>
        <div>
            @if ($this->partanersAndAssociates()->partaners_description)
                <p>{{ $this->partanersAndAssociates()->partaners_description }}</p>
            @else
                <p>Partaners descrption is not added</p>
            @endif
        </div>

        <div class="w-full h-1 bg-secondary my-5"></div>
    </div>

    <div class="w-[90%] mx-auto">
        <div class="w-full flex justify-end">
            @can('edit-settings')
                <button class="text-white bg-green-600 rounded-md p-2 mx-1 mt-3" type="button"
                        wire:click='createCompanyDetail'>
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </button>
            @endcan
        </div>
        @forelse ($this->partanersCompanyDetail() as $item)
            <div class="mt-2">
                <div class="flex justify-between items-center">
                    <h1 class="my-5 font-bold text-2xl">{{ $item->partaners_company_name }}</h1>

                    <div>
                        @can('edit-settings')
                            <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                                    wire:click='updateDetailModal({{ $item->id }})'>
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                            </button>
                            <button class="text-white bg-red-600 rounded-md p-2 mx-1 mt-3" type="button"
                                    wire:click='deleteDetail({{ $item->id }})'>
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        @endcan
                    </div>
                </div>
                <p>
                    {{ $item->partaners_company_description }}
                </p>
            </div>
            <div class="w-full flex  my-10">
                <div class="w-1/2 flex justify-end">
                    <img src="{{ asset('storage/' . $item->ceo_image_path) }}" alt="ceo image" />
                </div>
                <div class="w-1/2 ms-20 mt-20">
                    <h1 class="my-3 font-bold text-2xl">{{ $item->ceo_name }}</h1>
                    <span class="my-3 text-primary">CEO of {{ $item->partaners_company_name }}</span>
                    <p class="my-3">{{ $item->ceo_description }}</p>

                    <div class="w-full flex justify-end">
                        
                        <button class="px-4 py-3 bg-secondary rounded-lg text-white uppercase text-sm my-10"
                                type="button">see more</button>
                    </div>
                </div>

            </div>
            @if (!$loop->last)
                <div class="w-full h-1 bg-secondary my-5"></div>
            @endif
        @empty
            <div class="w-full flex my-10">
                <div class="w-1/2 flex justify-end">
                    <img src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="default image" />
                </div>
                <div class="w-1/2">
                    <div class="ms-20 mt-20">
                        <p class="text-xl">Ceo detail is not added.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    {{-- modal area --}}
    @include('modal.partaners-update-image-modal')
    @include('modal.partaners-update-description-modal')
    @include('modal.partaners-create-companydetail-modal')
    @include('modal.partaners-update-companydetail-modal')
</div>
