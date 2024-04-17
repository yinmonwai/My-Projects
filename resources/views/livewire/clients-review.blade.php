<div>
    <div class="w-full h-80 bg-primary mt-10">

        <div class="relative w-full" id="controls-carousel" data-carousel="static">
            <!-- Carousel wrapper -->
            <div class="relative h-56 overflow-hidden rounded-lg md:h-96">
                @foreach ($this->clientsReview() as $item)
                    <div class="hidden duration-700 ease-in-out " data-carousel-item>
                        <img class="absolute block w-20 left-1/3 bottom-1/4"
                            src="{{ asset('storage/' . $item->client_image_path) }}" alt="client review image" />
                        <div class="w-96 h-40 bg-secondary absolute left-[45%]
                         top-0 -translate-x-1/3 rounded-lg p-5 flex  justify-center text-white italic mt-5">{{ $item->client_review }}</div>
                         <div class="absolute left-[50%] top-56 -translate-x-1/2 text-white ms-10">
                            <span class="text-xl font-bold">{{ $item->client_name }} - {{ $item->client_company_name }} {{ $item->client_positions }}</span>
                         </div>
                         
                    </div>
                @endforeach
            </div>
            <!-- Slider controls -->
            <button class="absolute top-0 start-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
                    data-carousel-prev type="button">
                <span
                      class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
                    <svg class="w-4 h-4 text-white dark:text-gray-800 rtl:rotate-180" aria-hidden="true"
                         xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 1 1 5l4 4" />
                    </svg>
                    <span class="sr-only">Previous</span>
                </span>
            </button>
            <button class="absolute top-0 end-0 z-30 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
                    data-carousel-next type="button">
                <span
                      class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
                    <svg class="w-4 h-4 text-white dark:text-gray-800 rtl:rotate-180" aria-hidden="true"
                         xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="m1 9 4-4-4-4" />
                    </svg>
                    <span class="sr-only">Next</span>
                </span>
            </button>
        </div>
    </div>
</div>
