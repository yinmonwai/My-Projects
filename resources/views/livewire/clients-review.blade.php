<div>
    {{-- <link href="{{ asset('assets/css/flowbite.min.css') }}" rel="stylesheet"> --}}
    {{-- <link href="{{ asset('assets/js/flowbite.min.js') }}" rel="stylesheet"> --}}

    <div class="relative mx-auto w-full overflow-hidden bg-primary p-2 sm:p-4" x-data="imageSlider">

        <button class="absolute left-5 top-1/2 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-gray-100 shadow-md"
                @click="previous()">
            <i class="fas fa-chevron-left text-2xl font-bold text-gray-500"></i>
        </button>

        <button class="absolute right-5 top-1/2 z-10 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-gray-100 shadow-md"
                @click="forward()">
            <i class="fas fa-chevron-right text-2xl font-bold text-gray-500"></i>
        </button>
        <div class="relative h-80 mx-auto mt-10" style="width: 40rem">
            {{-- <template x-for="(item, index) in clientsReview">
                <div class="absolute top-0" x-show="currentIndex == index + 1"
                     x-transition:enter="transition transform duration-300" x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100" x-transition:leave="transition transform duration-300"
                     x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
                    <div class="flex justify-end">
                        <div class="mb-5">
                            @can('edit-settings')
                                <button class="text-white bg-green-600 rounded-md p-2 mx-1 mt-3" type="button"
                                        wire:click='createClientReview'>
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                    </svg>
                                </button>
                                <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                                        wire:click='openModal(item.id)'>
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                    </svg>
                                </button>
                                <button class="text-white bg-red-600 rounded-md p-2 mx-1 mt-3" type="button"
                                        wire:click='deleteClientReview(item.id)'>
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                </button>
                            @endcan
                        </div>
                    </div>
                    <div>
                        <div class="p-10 bg-secondary rounded-lg mb-5 text-white relative ms-10"
                             x-data="{
                                 hasClientsReview: item.client_review !== ''
                             }">
                            <p x-text="item.client_review"></p>

                            <div class="absolute left-10 bottom-0 translate-y-1/2 text-secondary text-2xl rotate-180 ">
                                <i class="fa-solid fa-play"></i>
                            </div>
                        </div>
                        <div class="flex items-center mt-10 ">
                            <div>
                                <img class="rounded-full w-20 h-20" alt="item"
                                     :src="`http://127.0.0.1:8000/storage/${item.client_image_path}`" />
                            </div>
                            <div class="ms-5 text-lg font-bold text-white">
                                <div>
                                    <span x-text="item.client_name"> </span>
                                    <span x-text="item.client_company_name">Client company name</span>
                                    <span x-text="item.client_positions">Client positions</span>
                                </div>
                                <template x-for="(rating_item, index) in Number(item.client_ratings)">
                                    <svg class="w-6 h-6 inline text-yellow-500" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <path fill-rule="evenodd"s
                                              d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z"
                                              clip-rule="evenodd" />
                                    </svg>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </template> --}}
            <div class="flex justify-end">
                <div class="mb-5">
                    @can('edit-settings')
                        <button class="text-white bg-green-600 rounded-md p-2 mx-1 mt-3" type="button"
                                wire:click='createClientReview'>
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </button>
                        <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                                wire:click='openModal(item.id)'>
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        <button class="text-white bg-red-600 rounded-md p-2 mx-1 mt-3" type="button"
                                wire:click='deleteClientReview(item.id)'>
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>
                        </button>
                    @endcan
                </div>
            </div>
            <div>
                <div class="p-10 bg-secondary rounded-lg mb-5 text-white relative ms-10"
                     x-data="{
                         hasClientsReview: item.client_review !== ''
                     }">
                    <p x-text="item.client_review"></p>

                    <div class="absolute left-10 bottom-0 translate-y-1/2 text-secondary text-2xl rotate-180 ">
                        <i class="fa-solid fa-play"></i>
                    </div>
                </div>
                <div class="flex items-center mt-10 ">
                    <div>
                        <img class="rounded-full w-20 h-20" alt="item"
                             :src="`http://127.0.0.1:8000/storage/${item.client_image_path}`" />
                    </div>
                    <div class="ms-5 text-lg font-bold text-white">
                        <div>
                            <span x-text="item.client_name"> </span>
                            <span x-text="item.client_company_name">Client company name</span>
                            <span x-text="item.client_positions">Client positions</span>
                        </div>
                        <template x-for="(rating_item, index) in Number(item.client_ratings)">
                            <svg class="w-6 h-6 inline text-yellow-500" xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 24 24" fill="currentColor">
                                <path fill-rule="evenodd"s
                                      d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z"
                                      clip-rule="evenodd" />
                            </svg>
                        </template>
                    </div>
                </div>
            </div>
            

        </div>
    </div>

    {{-- modal area --}}
    @include('modal.home-create-clientreview-modal')
    @include('modal.home-update-clientreview-modal')

    <script>
        let clientsReview = @json($clientsReview);

        document.addEventListener("alpine:init", () => {
            Alpine.data("imageSlider", () => ({
                currentIndex: 1,
                clientsReview: clientsReview,
                previous() {
                    if (this.currentIndex > 1) {
                        this.currentIndex = this.currentIndex - 1;
                    }
                },
                forward() {
                    if (this.currentIndex < this.clientsReview.length) {
                        this.currentIndex = this.currentIndex + 1;
                    }
                },
            }));
        });
    </script>
</div>

{{-- <div class="relative w-full" id="animation-carousel" data-carousel="slide">
        <!-- Carousel wrapper -->
        <div class="relative h-56 overflow-hidden md:h-96 bg-primary">
            @forelse ($this->clientsReview() as $item)
                <div class="hidden duration-700 ease-in-out" data-carousel-item>

                    <div class="w-[60%] p-5 bg-secondary absolute left-1/3 -translate-x-7 top-0 mt-20 rounded-lg">
                        <p class="text-white">{{ $item->client_review }}</p>

                    </div>
                    <div class="absolute left-1/2 top-1/2 -translate-x-72 -translate-y-1/2 w-full mt-20">
                        <div class="flex items-center">
                            <img class="w-24 h-24 rounded-full"
                                 src="{{ asset('storage/' . $item->client_image_path) }}" alt="client image">
                            <div>
                                <span class="text-white font-bold text-xl ps-5">{{ $item->client_name }} - </span>
                                <span class="text-white font-bold text-xl px-2">{{ $item->client_company_name }}</span>
                                <span class="text-white font-bold text-xl px-2">{{ $item->client_positions }}</span>
                            </div>
                            <div>
                                @for ($i = 0; $i < $item->client_ratings; $i++)
                                    <svg class="w-6 h-6 inline text-yellow-500" xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 24 24" fill="currentColor">
                                        <path fill-rule="evenodd"
                                              d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z"
                                              clip-rule="evenodd" />
                                    </svg>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="flex justify-end mr-20 mt-3">
                    <button class="text-white bg-green-600 rounded-md p-2 mx-1 mt-3" type="button"
                            wire:click='createClientReview'>
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </button>
                </div>
                <div class="text-white text-center text-2xl mt-10">
                    <span>There is no client reviews.</span>
                </div>
            @endforelse
        </div>

        <!-- Slider controls -->
        <button class="absolute top-0 z-40 start-0 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
                data-carousel-prev type="button">
            <span
                  class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 group-hover:bg-white/50 group-focus:ring-4 group-focus:ring-white group-focus:outline-none">
                <svg class="w-4 h-4 text-white rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                     fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 1 1 5l4 4" />
                </svg>
                <span class="sr-only">Previous</span>
            </span>
        </button>
        <button class="absolute top-0 z-40 end-0 flex items-center justify-center h-full px-4 cursor-pointer group focus:outline-none"
                data-carousel-next type="button">
            <span
                  class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 group-hover:bg-white/50 group-focus:ring-4 group-focus:ring-white group-focus:outline-none">
                <svg class="w-4 h-4 text-white rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                     fill="none" viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="m1 9 4-4-4-4" />
                </svg>
                <span class="sr-only">Next</span>
            </span>
        </button>
    </div> --}}
