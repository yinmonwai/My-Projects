<!-- Main modal -->
@if ($footerServicesCreateStatus)
    <div class="overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 max-h-full bg-[rgba(0,0,0,0.4)]"
         aria-hidden="true" tabindex="-1">
        <div class="relative p-4 w-full max-w-lg max-h-full left-1/2 -translate-x-1/2">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t">
                    <h3 class="text-xl font-semibold text-gray-900">
                        Create Footer
                    </h3>
                    <button class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                            type="button" wire:click='closeFooterCreateeModal'>
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <div class="">
                    <div class="mt-5">
                        <livewire:success-alert />
                    </div>
                    <div class="px-5 py-3">
                        @for ($i = 0; $i < $number; $i++)
                            <div class="w-full flex items-center my-3">
                                <input class="border border-gray-600 rounded-md focus:border-primary p-2 w-full mx-2 "
                                       type="text" wire:model='serviceName.{{ $i+1 }}' placeholder="Service name" />
                                @if ($i == 0)
                                    <button class=" mx-2 bg-transparent hover:bg-primary border border-primary hover:text-white rounded-md p-2"
                                            type="button" wire:click='increaseInput'>
                                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                             viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M12 4.5v15m7.5-7.5h-15" />
                                        </svg>
                                    </button>
                                @else
                                    <button class=" mx-2 bg-transparent hover:bg-red-600 border border-red-600 hover:text-white rounded-md p-2"
                                            type="button" wire:click='decreaseInput'>
                                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                             viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        @endfor
                    </div>
                </div>
                <!-- Modal footer -->
                <div class="flex justify-end items-center p-4 md:p-5 border-t border-gray-200 rounded-b">
                    <button class="text-white bg-primary hover:bg-primary focus:ring-4 focus:outline-none focus:ring-primary font-medium rounded-lg text-sm px-5 py-2.5 text-center"
                            type="button" wire:click='saveServices'>Save</button>
                </div>
            </div>
        </div>
    </div>
@endif
