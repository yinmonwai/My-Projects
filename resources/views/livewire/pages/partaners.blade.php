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
            <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                    wire:click='updateImageModal'>
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                </svg>
            </button>
        </div>
    </div>

    <div class="w-[90%] mx-auto relative">
        <div class="my-5">
            <h3 class="text-2xl font-bold">Our Partaners</h3>
            <div class="w-14 h-1 bg-secondary my-3"></div>
        </div>
        <div>
            @if ($this->partanersAndAssociates()->partaners_description)
                <p>{{ $this->partanersAndAssociates()->partaners_description }}</p>
            @else
                <p>Partaners descrption is not added</p>
            @endif
        </div>
        <div class="absolute right-16 top-0 z-30 text-white">
            <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button" wire:click='updateDesModal'>
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                </svg>
            </button>
        </div>
        <div class="w-full h-1 bg-secondary my-5"></div>
    </div>

    {{-- modal area --}}
    @include('modal.partaners-update-image-modal')
    @include('modal.partaners-update-description-modal')
</div>
