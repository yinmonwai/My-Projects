<div>
    <div class="w-full h-80 bg-primary mt-10 pb-5">
        <div class="relative w-full" id="controls-carousel" data-carousel="static">
            <!-- Carousel wrapper -->
            <div class="relative h-56 overflow-hidden rounded-lg md:h-96">
                @foreach ($this->clientsReview() as $item)
                    <div class="hidden duration-700 ease-in-out" data-carousel-item wire:ignore.self>
                        <div class="flex justify-center items-center w-full h-full mt-20 pb-10">
                            <img class=" block w-20" src="{{ asset('storage/' . $item->client_image_path) }}"
                                 alt="client review image" wire:click='openModal({{ $item->id }})' />
                            <div
                                 class="w-[40rem] h-44 bg-secondary absolute left-[33%]
                                 top-0  rounded-lg p-5 flex  justify-center text-white italic mt-5">
                                <div>
                                    @if ($reviewStatus)
                                        <textarea class="border border-gray-600 inline-block py-2 text-gray-800 w-[35rem] italic px-2 mx-4 rounded-lg focus:ring-primary focus:border focus:border-primary  "
                                               wire:model='review' wire:keydown.enter='updateClientReview' rows="5" cols="10"></textarea>
                                    @else
                                        <span class="mt-5 block" wire:click='openClientReview({{ $item->id }})'> {{ $item->client_review }}</span>
                                    @endif
                                </div>
                                <div class="absolute left-5 -bottom-[0.9rem]">
                                    <i class="fa-solid fa-play rotate-180 text-xl text-secondary"></i>
                                </div>
                            </div>

                            <div class="text-white ms-6 ">
                                @if ($clientnameStatus)
                                    <input class="border border-gray-600 inline-block py-2 text-xl font-bold text-gray-800 w-1/3 px-2 mx-4"
                                           wire:model='clientName' wire:keydown.enter='updateClientname' />
                                @else
                                    <span class="text-xl font-bold"
                                          wire:click='openEditClientname({{ $item->id }})'>{{ $item->client_name }}
                                        - </span>
                                @endif
                                @if ($companynameStatus)
                                    <input class="border border-gray-600 inline-block py-2 text-xl font-bold text-gray-800 w-1/3  px-2 mx-4"
                                           wire:model='companyName' wire:keydown.enter='updateCompanyname' />
                                @else
                                    <span class="text-xl font-bold"
                                          wire:click='openEditCompanyname({{ $item->id }})'>{{ $item->client_company_name }}
                                    </span>
                                @endif
                                @if ($clientPositionStatus)
                                    <input class="border border-gray-600 inline-block py-2 text-xl font-bold text-gray-800 w-1/3  px-2 mx-4"
                                           wire:model='clientPositions' wire:keydown.enter='updateClientPositions' />
                                @else
                                    <span class="text-xl font-bold"
                                          wire:click='openEditClientpositions({{ $item->id }})'>
                                        {{ $item->client_positions }}</span>
                                @endif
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
    @include('modal.home-clientreview-modal')
</div>
