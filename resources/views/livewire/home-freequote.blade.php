<div>
    <div class="w-full h-56 overflow-hidden mt-10 relative">
        <img class="w-full h-full object-cover"
             src="{{ asset('storage/' . $this->homeFreequote()->free_quote_image_path) }}" alt="freequote image " />
        <div class="w-full h-full absolute left-0 top-0 z-10 flex">
            <div class="w-1/2 text-white flex justify-center">
                <div class="mt-16 ms-24">
                    <h1 class="font-bold text-5xl">Get a free quote today</h1>
                    <p class="my-5">{{ $this->homeFreequote()->free_quote_description }}</p>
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
        <div class="w-full h-full absolute left-0 top-0 bg-secondary opacity-70"></div>
    </div>
</div>
