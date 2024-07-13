<div>
    <div class="w-full h-56 overflow-hidden mt-10 relative">
        @if ($this->homeFreequote()?->free_quote_image_path)
            <img class="w-full h-full object-cover"
                src="{{ asset('storage/' . $this->homeFreequote()->free_quote_image_path) }}" alt="freequote image " />
        @else
             <img class="w-full h-full object-cover"
                src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="default image " />
        @endif
        <div class="w-full h-full absolute left-0 top-0 z-10 flex">
            <div class="w-1/2 text-white flex justify-center">
                <div class="mt-16 ms-24">
                    <h1 class="font-bold text-5xl">Get a free quote today</h1>
                    <p class="my-5">{{ $this->homeFreequote()?->free_quote_description }}</p>
                </div>
            </div>
            <div class="w-1/2 relative">
                <div class=" flex justify-center w-full h-full items-center">
                    <button class="bg-primary px-4 py-3 rounded-lg focus:border-primary focus:ring-primary text-white"
                            type="button">
                        Call us today
                    </button>
                </div>
                <div class="absolute right-5 top-5  z-30 text-primary">
                    @can('edit-settings')
                        <button class="bg-primary w-10 h-10 flex justify-center items-center rounded-lg text-white focus:ring-primary"
                                type="button" wire:click='openModal'>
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
        <div class="w-full h-full absolute left-0 top-0 bg-secondary opacity-70" wire:click='openModal'></div>
    </div>

    {{-- modal area --}}
    @include('modal.home-freequote-modal')
</div>
