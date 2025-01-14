<div>
    <div class="w-full h-52 relative">
        @if ($this->ourServices()?->main_image_path)
            <img class="w-full h-full object-cover" src="{{ asset('storage/' . $this->ourServices()?->main_image_path) }}"
                 alt="image path" />
        @else
            <img class="w-full h-full object-cover" src="{{ asset('defaultImage/defaultImage.jpg') }}"
                 alt="default image" />
        @endif
        <div class="absolute left-0 top-0 bg-black opacity-50 w-full h-full"></div>
        <div class="absolute left-1/2 top-1/2  z-10 -translate-x-1/2 -translate-y-1/2">
            <h1 class="text-2xl text-white font-bold italic">Our Services</h1>
        </div>
        <div class="absolute right-16 top-5 z-30 text-white">
            @can('edit-settings')
                <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                        wire:click='updateMainImageModal'>
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                </button>
            @endcan
        </div>
    </div>

    <div class="w-full flex">
        <div class="w-1/2 ms-20">
            <div class="mx-10 mt-10">
                @if ($this->ourServices()?->intro_image_path)
                    <img src="{{ asset('storage/' . $this->ourServices()?->intro_image_path) }}"
                         alt="intro image path" />
                @else
                    <img src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="default image" />
                @endif
            </div>
        </div>
        <div class="w-1/2 ms-20">
            <div class="w-[90%] mt-20">
                <div class="flex justify-end items-center text-white">
                    @can('edit-settings')
                        <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                                wire:click='updateOurServicesIntroModal'>
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                    @endcan
                </div>
                @if ($this->ourServices()?->our_services_title)
                    <h1 class="text-xl font-bold">{{ $this->ourServices()->our_services_title }}</h1>
                @else
                    <h1 class="text-xl font-bold">Our services title is not added</h1>
                @endif
                <div class="w-14 h-1 bg-secondary my-3"></div>
                @if ($this->ourServices()?->our_services_description)
                    <p class="my-5">
                        {{ $this->ourServices()?->our_services_description }}
                    </p>
                @else
                    <p class="my-5">
                        Our services description is not added
                    </p>
                @endif

                <div class="mt-10">
                    <a class="uppercase font-bold" href="">learn more
                        <svg class="w-6 h-6 inline" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

     <div class="flex w-full justify-center mt-20">
        <div class="w-1/3 my-3 flex ms-20 relative">
            <div class="my-3 mx-3">
                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                </svg>
            </div>
            <div class=" w-full mx-3 mb-10">
                @if ($this->ourServices()?->title_1)
                    <h3 class="text-xl font-bold my-3">{{ $this->ourServices()?->title_1 }}</h3>
                @else
                    <h3 class="text-xl font-bold my-3">Title 1</h3>
                @endif

                @if ($this->ourServices()?->description_1)
                    <p>
                        {{ $this->ourServices()?->description_1 }}
                    </p>
                @else
                    <p>
                        Description 1
                    </p>
                @endif
                <div class="mt-5">
                    <a class="uppercase font-bold text-sm" href="">learn more
                        <svg class="w-6 h-6 inline" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
            <div class="absolute right-16 -top-5 z-30 text-white">
                @can('edit-settings')
                    <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                            wire:click='services1Modal'>
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>
                    </button>
                @endcan
            </div>
        </div>

        <div class="w-1/3 my-3 flex ms-20 relative">
            <div class="my-3 mx-3">
                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
            </div>
            <div class=" w-full mx-3 mb-10">
                @if ($this->ourServices()?->title_2)
                    <h3 class="text-xl font-bold my-3">{{ $this->ourServices()?->title_2 }}</h3>
                @else
                    <h3 class="text-xl font-bold my-3">Title 2</h3>
                @endif

                @if ($this->ourServices()?->description_2)
                    <p>
                        {{ $this->ourServices()?->description_2 }}
                    </p>
                @else
                    <p>
                        Description 2
                    </p>
                @endif
                <div class="mt-5">
                    <a class="uppercase font-bold text-sm" href="">learn more
                        <svg class="w-6 h-6 inline" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
            <div class="absolute right-16 -top-5 z-30 text-white">
                @can('edit-settings')
                    <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                            wire:click='services2Modal'>
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>
                    </button>
                @endcan
            </div>
        </div>
        <div class="w-1/3 my-3 flex ms-20 relative">
            <div class="my-3 mx-3">
                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="m7.875 14.25 1.214 1.942a2.25 2.25 0 0 0 1.908 1.058h2.006c.776 0 1.497-.4 1.908-1.058l1.214-1.942M2.41 9h4.636a2.25 2.25 0 0 1 1.872 1.002l.164.246a2.25 2.25 0 0 0 1.872 1.002h2.092a2.25 2.25 0 0 0 1.872-1.002l.164-.246A2.25 2.25 0 0 1 16.954 9h4.636M2.41 9a2.25 2.25 0 0 0-.16.832V12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 12V9.832c0-.287-.055-.57-.16-.832M2.41 9a2.25 2.25 0 0 1 .382-.632l3.285-3.832a2.25 2.25 0 0 1 1.708-.786h8.43c.657 0 1.281.287 1.709.786l3.284 3.832c.163.19.291.404.382.632M4.5 20.25h15A2.25 2.25 0 0 0 21.75 18v-2.625c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125V18a2.25 2.25 0 0 0 2.25 2.25Z" />
                </svg>
            </div>
            <div class=" w-full mx-3 mb-10">
                @if ($this->ourServices()?->title_3)
                    <h3 class="text-xl font-bold my-3">{{ $this->ourServices()?->title_3 }}</h3>
                @else
                    <h3 class="text-xl font-bold my-3">Title 1</h3>
                @endif

                @if ($this->ourServices()?->description_3)
                    <p>
                        {{ $this->ourServices()?->description_3 }}
                    </p>
                @else
                    <p>
                        Description 3
                    </p>
                @endif
                <div class="mt-5">
                    <a class="uppercase font-bold text-sm" href="">learn more
                        <svg class="w-6 h-6 inline" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17.25 8.25 21 12m0 0-3.75 3.75M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
            <div class="absolute right-16 -top-5 z-30 text-white">
                @can('edit-settings')
                    <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                            wire:click='services3Modal'>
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

    {{-- modal area --}}
    @include('modal.ourservices-update-mainImages-modal')
    @include('modal.ourservices-update-intro-modal')
    @include('modal.ourservices1-update-modal')
    @include('modal.ourservices2-update-modal')
    @include('modal.ourservices3-update-modal')
</div>
