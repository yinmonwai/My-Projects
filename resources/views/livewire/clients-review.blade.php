<div>
    <div class="w-full h-80 bg-primary mt-10 pb-5 relative">
        <div class="relative w-full" id="controls-carousel" data-carousel="static">
            <!-- Carousel wrapper -->
            <div class="relative h-56 overflow-hidden rounded-lg md:h-96">
                @foreach ($this->clientsReview() as $item)
                    <div class="absolute right-20 top-5 z-30 text-primary flex items-center" >
                        <button class="text-white bg-green-600 rounded-md p-2 mx-1 mt-3" type="button"
                                wire:click='createClientReview'>
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                 stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </button>
                        <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                                wire:click='openModal({{ $item->id }})'>
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                 stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        <button class="text-white bg-red-600 rounded-md p-2 mx-1 mt-3" type="button"
                                wire:click='deleteClientReview({{ $item->id }})'>
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                 stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>
                        </button>
                    </div>
                    <div class="hidden duration-700 ease-in-out" data-carousel-item wire:ignore.self-start>
                        <div class="flex justify-center items-center w-full h-full mt-20 pb-10">
                            @if ($item->client_image_path)
                                <img class=" block w-20 h-20 rounded-full"
                                     src="{{ asset('storage/' . $item->client_image_path) }}"
                                     alt="client review image" />
                            @else
                                <img class=" block w-20 h-20 rounded-full"
                                     src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="default" />
                            @endif
                            <div
                                 class="w-[40rem] h-44 bg-secondary absolute left-[33%]
                                 top-0  rounded-lg p-5 flex  justify-center text-white italic mt-5">
                                <div class="flex justify-start">
                                    <span class="mt-5 block">
                                        {{ $item->client_review }}</span>
                                </div>
                                <div class="absolute left-5 -bottom-[0.9rem]">
                                    <i class="fa-solid fa-play rotate-180 text-xl text-secondary"></i>
                                </div>
                            </div>

                            <div class="text-white ms-6 ">
                                <span class="text-xl font-bold">{{ $item->client_name }}
                                    - </span>

                                <span class="text-xl font-bold">{{ $item->client_company_name }}
                                </span>

                                <span class="text-xl font-bold">
                                    {{ $item->client_positions }}</span>
                            </div>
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
    {{-- modal area --}}
    @include('modal.home-create-clientreview-modal')
    @include('modal.home-update-clientreview-modal')
</div>
