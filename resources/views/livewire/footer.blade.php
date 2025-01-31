 <div>
    <div class="bg-primary w-full py-10">
        <div class="flex">
            <div class="w-1/2 mt-5">
                <div class="flex justify-end">
                    @can('edit-settings')
                            <button class="text-white bg-green-600 rounded-md p-2 mx-1 mt-3" type="button" wire:click='createModal'>
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                    @endcan
                </div>

                @foreach ($this->footer() as $item)
                    <div class="text-white ms-10 mt-5 font-arial">
                        <div class="w-full flex items-center justify-between">
                            <h3 class="font-bold text-2xl">{{ $item->title }}</h3>
                            <div>
                                @can('edit-settings')
                                    <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                                            wire:click='openUpdateModal({{ $item->id }})'>
                                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                        </svg>
                                    </button>
                                    <button class="text-white bg-red-600 rounded-md p-2 mx-1 mt-3" type="button"
                                            wire:click='delete({{ $item->id }})'>
                                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                @endcan
                            </div>
                        </div>
                        <p class="mt-5 font-arial">
                            {{ $item->description }}
                        </p>
                    </div>
                @endforeach
            </div>
            <div class="w-1/2">
                <div class="w-1/2">
                    <div class="ms-20 mt-5">
                        <h3 class="font-bold text-xl text-white flex items-center font-arial">
                            <span>Our Services</span>
                            <span class="ms-10">
                                @can('edit-settings')
                                    <button class="text-white bg-green-600 rounded-md p-2 mx-1 mt-3" type="button"
                                            wire:click='createServicesModal'>
                                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                        </svg>
                                    </button>
                                @endcan
                            </span>
                        </h3>
                        {{-- <ul class="text-white font-arial">
                            @foreach ($this->footerServices() as $item)
                                <li class="flex w-full items-center justify-between">
                                    <div class="mx-2 my-2">
                                        {{ $item->service_name }}
                                    </div>
                                    <div class="mx-2 my-2">
                                        @can('edit-settings')
                                            <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                                                    wire:click='openServiceUpdateModal({{ $item->id }})'>
                                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                </svg>
                                            </button>
                                            <button class="text-white bg-red-600 rounded-md p-2 mx-1 mt-3" type="button"
                                                    wire:click='deleteService({{ $item->id }})'>
                                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                </svg>
                                            </button>
                                        @endcan
                                    </div>
                                </li>
                            @endforeach
                        </ul> --}}
                        <ul class="w-full text-white">
                            @foreach ($this->footerServices() as $item)
                                <li class="w-96 text-white ms-10 mt-5 font-arial flex items-center justify-between">
                                     <span class="text-left w-full">{{ $item->service_name }}</span>
                                    <div class="flex space-x-2">
                                        @can('edit-settings')
                                            <button class="text-white bg-secondary rounded-md p-2" type="button"
                                                    wire:click='openServiceUpdateModal({{ $item->id }})'>
                                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                     viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                </svg>
                                            </button>
                                            <button class="text-white bg-red-600 rounded-md p-2 mr-6" type="button"
                                                    wire:click='deleteService({{ $item->id }})'>
                                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                     viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                </svg>
                                            </button>
                                        @endcan
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                        
                        

                      







                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('modal.footer-create-modal')
    @include('modal.footer-update-modal')
    @include('modal.footer-create-services-modal')
    @include('modal.footer-update-services-modal')
</div> 
