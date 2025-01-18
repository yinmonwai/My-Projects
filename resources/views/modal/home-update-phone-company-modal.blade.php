<!-- Main modal -->
@if ($updatePhoneStatus)
    <div class="overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 max-h-full bg-[rgba(0,0,0,0.4)]"
         aria-hidden="true" tabindex="-1">
        <div class="relative p-4 w-full max-w-lg max-h-full left-1/2 -translate-x-1/2">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t">
                    <h3 class="text-xl font-semibold text-gray-900">
                        Create Contactus
                    </h3>
                    <button class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                            type="button" wire:click='closeUpdatePhoneModal'>
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <div class="px-5 mb-5">
                    <div class="mt-5">
                        <livewire:success-alert />
                    </div>
                    <div>
                        Opening Hour<input class="border border-gray-600 rounded-md focus:border-primary p-2 mt-3 w-full"
                               type="text" wire:model='workingHour' placeholder="workingHour"/>
                    </div>
                    <div>
                        Email<textarea class="border border-gray-600 rounded-md focus:border-primary p-2 mt-3 w-full"
                               type="text" wire:model='email' placeholder="Email"></textarea>
                    </div>
                     <div> 
                        Phone<textarea class="border border-gray-600 rounded-md focus:border-primary p-2 mt-3 w-full"
                               type="text" wire:model='phone_number' placeholder="Phone"></textarea>
                    </div> 
                    
                    
                    {{-- <div>
                        <input class="border border-gray-600 rounded-md focus:border-primary p-2 mt-3 w-full"
                               type="text" wire:model='address' placeholder="Adderss"/>
                    </div> --}}
                </div>
                <!-- Modal footer -->
                <div class="flex justify-end items-center p-4 md:p-5 border-t border-gray-200 rounded-b pt-3">
                    <button class="text-white bg-primary hover:bg-primary focus:ring-4 focus:outline-none focus:ring-primary font-medium rounded-lg text-sm px-5 py-2.5 text-center"
                            type="button" wire:click='savePhonenumber'>Save</button>
                </div>
            </div>
        </div>
    </div>
@endif
