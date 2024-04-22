<div>
    <div class="relative">
        <div class="relative w-full" id="animation-carousel" data-carousel="static">
            <!-- Carousel wrapper -->
            <div class="relative h-56 overflow-hidden md:h-96">
                @foreach ($this->carouselItems() as $item)
                    <div class="hidden duration-200 ease-linear" data-carousel-item wire:key='{{ $item->id }}'
                          wire:ignore.self-start>
                        <div class="w-full">
                            @if ($item->banner_image_path)
                                <img class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2 "
                                    src="{{ asset('storage/' . $item->banner_image_path) }}"
                                    alt="carousel image {{ $item->id }}">
                            @else
                                 <img class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2 "
                                    src="{{ asset('defaultImage/defaultImage.jpg') }}"
                                    alt="default image">
                            @endif
                            <div class="absolute bg-black opacity-50 inset-0"></div>
                            <div class="absolute left-28 top-20">
                                <p class="text-white font-bold text-2xl py-1">Welcome To </p>
                                <p class="text-secondary font-bold text-7xl py-1">Dennis Finance</p>
                                <p class="text-white font-bold text-2xl py-1 mb-5">{{ $item->banner_description }}</p>
                                <livewire:button :label="$buttonLabel" />
                            </div>
                            <div class="absolute right-16 top-5 z-30 text-white">
                                <button type="button" wire:click='openModal({{ $item->id }})' class="bg-primary w-10 h-10 flex justify-center items-center rounded-lg focus:ring-primary">
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                         viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <!-- Slider controls -->
            <button class="absolute top-0 z-40 start-0 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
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
            <button class="absolute top-0 z-40 end-0 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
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
    {{-- modal area --}}
    @include('modal.home-carousel-modal')
</div>
