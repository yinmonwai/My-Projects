<div>
    <div class="w-full h-56 overflow-hidden mt-10 relative" >
        <img class="w-full h-full object-cover"
             src="{{ asset('storage/' . $this->homeFreequote()->free_quote_image_path) }}" alt="freequote image " />
        <div class="w-full h-full absolute left-0 top-0 z-10 flex">
            <div class="w-1/2 text-white flex justify-center">
                <div class="mt-16 ms-24">
                    <h1 class="font-bold text-5xl">Get a free quote today</h1>
                    @if ($descriptionStatus)
                         <input class="border border-gray-600 py-2 text-gray-800 w-full px-2 mt-5 focus:border                                                                   focus:border-primary focus:ring-primary"
                           wire:model='description' wire:keydown.enter='updateDescription' />
                    @else
                        <p class="my-5" wire:click='openEditModeDes({{ $this->homeFreequote()->id }})'>{{ $this->homeFreequote()->free_quote_description }}</p>
                    @endif
                </div>
            </div>
            <div class="w-1/2">
                <div class=" flex justify-center w-full h-full items-center">
                    <button type="button" class="bg-primary px-4 py-3 rounded-lg focus:border-primary focus:ring-primary text-white">
                        Call us today
                    </button>
                </div>
            </div>
        </div>
        <div class="w-full h-full absolute left-0 top-0 bg-secondary opacity-70" wire:click='openModal'></div>
    </div>

    {{-- modal area --}}
    {{-- @include('modal.home-freequote') --}}
</div>
