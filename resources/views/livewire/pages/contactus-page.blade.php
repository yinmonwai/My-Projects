<div>
    <div class="w-full h-52 relative">

        @if ($this->contactus()?->main_image_path)
            <img class="w-full h-full object-cover" src="{{ asset('storage/' . $this->contactus()?->main_image_path) }}"
                 alt="image path" />
        @else
            <img class="w-full h-full object-cover" src="{{ asset('defaultImage/defaultImage.jpg') }}"
                 alt="default image" />
        @endif
        <div class="absolute left-0 top-0 bg-black opacity-50 w-full h-full"></div>
        <div class="absolute left-1/2 top-1/2  z-10 -translate-x-1/2 -translate-y-1/2">
            <h1 class="text-2xl text-white font-bold italic font-arial">Contact Us</h1>
        </div>
        <div class="absolute right-16 top-5 z-30 text-white">
            @can('edit-settings')
                <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button" wire:click='contactusModal("background")'>
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                </button>
            @endcan
        </div>
    </div>

     {{-- <div class="flex flex-col items-center w-full text-white bg-primary">
        <div class="w-full text-white flex flex-col items-center font-arial">
            <div class="flex w-80 px-5 mb-2 items-center justify-between">
                <div class="flex items-center">
                    <h4 class="font-bold text-lg mr-2 text-secondary mt-6">Opening Hour</h4>
                    <p class="mt-6">{{ $this->companyContactInfo()->working_hour ? $this->companyContactInfo()->working_hour : 'Working hour is not added' }}</p>
                </div>
            </div>
            <div class="flex w-80 px-5 mb-2  items-center justify-between">
                <div class="flex items-center">
                    <h4 class="font-bold text-lg mr-2 mb-5 text-secondary">Email</h4>
                    <p>{{ $this->companyContactInfo()->email ? $this->companyContactInfo()->email : 'Email is not added' }}</p>
                </div>
            </div> 
            
            
            <div class="flex w-80 px-5 mb-2  items-center justify-between">
                <div class="flex items-center">
                    <h4 class="font-bold text-lg mr-2 text-secondary">Phone</h4>
                    <p>{{ $this->companyContactInfo()->phone_number ? $this->companyContactInfo()->phone_number : 'Phone number is not added' }}</p>
                </div>
                <div class="flex justify-end px-8 py-5">
                @can('edit-settings')
                
            <button class="text-white bg-secondary rounded-md p-2" type="button" wire:click='updatePhoneModal'>
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                </svg>
            </button>
        
            @endcan 
        </div>
            
        </div>


        
    </div>
</div>
     --}}
    

     <div class="flex justify-between items-center px-5 mb-2 bg-primary">
        
        <div class="flex flex-col items-center flex-1">
            <div class=" flex items-center">
                <h4 class="w-32 font-bold text-lg mr-2 text-secondary mt-8">Opening Hour</h4>
                <p class="w-32  text-white mt-8">
                    {{ $this->companyContactInfo()->working_hour ? $this->companyContactInfo()->working_hour : 'Working hour is not added' }}
                </p>
            </div>
            <div class=" flex items-center">
                <h4 class="w-32 font-bold text-lg mr-2 text-secondary mb-6">Email</h4>
                <p class="w-32 text-white">
                    {{ $this->companyContactInfo()->email ? $this->companyContactInfo()->email : 'Email is not added' }}
                </p>
            </div>
            <div class=" flex items-center mb-8">
                <h4 class="w-32 font-bold text-lg mr-2 text-secondary  mb-6">Phone</h4>
                <p class="w-32 text-white">
                    {{ $this->companyContactInfo()->phone_number ? $this->companyContactInfo()->phone_number : 'Phone number is not added' }}
                </p>
            </div>
        </div>
    
      
        <div class="flex items-center justify-end">
            @can('edit-settings')
            <button class="text-white bg-secondary rounded-md p-2" type="button" wire:click='updatePhoneModal'>
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
            </button>
            @endcan
        </div>
    </div>
    

    <div class="flex justify-center min-h-screen items-center bg-gray-100">
        <div class="flex flex-row bg-white rounded-lg shadow-lg overflow-hidden mx-5">
            @if ($this->contactus()?->form_image_path)
                 <div class="w-1/2">
                    <img src="{{ asset('storage/' . $this->contactus()?->form_image_path) }}" alt="Contact Us Image" class="w-full h-full object-cover">
                </div>
            @else
                <div class="w-1/2">
                    <img src="{{ asset('assets/images/contact_us.jpg') }}" alt="Default Contact Us Image" class="w-full h-full object-cover">
                </div>
            @endif
            <div class="absolute text-white">
                @can('edit-settings')
                    <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button" wire:click='contactusModal("image")'>
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>
                    </button>
                @endcan
            </div>
            <div class="w-1/2 p-6 bg-white">
                <h3 class="text-center font-bold text-2xl mb-4 font-arial text-primary">Contact Us</h3>
                <form action="" wire:submit.prevent='submitContactForm'>
                    <div class="flex space-x-4 mb-4">
                        <div class="w-1/2">
                            <input class="font-arial py-2 px-3 border border-gray-300 rounded-md w-full placeholder-gray-400" type="text" wire:model='firstName' placeholder="First Name" />
                            @error('firstName')
                                <div class="text-red-500 text-sm mt-1 font-arial">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="w-1/2">
                            <input class="font-arial py-2 px-3 border border-gray-300 rounded-md w-full placeholder-gray-400" type="text" wire:model='lastName' placeholder="Last Name" />
                            @error('lastName')
                                <div class="text-red-500 text-sm mt-1 font-arial">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-4">
                        <input class="font-arial py-2 px-3 border border-gray-300 rounded-md w-full placeholder-gray-400" type="text" wire:model='phoneNumber' placeholder="Phone Number" />
                        @error('phoneNumber')
                            <div class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <input class="font-arial py-2 px-3 border border-gray-300 rounded-md w-full placeholder-gray-400" type="text" wire:model='subject' placeholder="Subject" />
                        @error('subject')
                            <div class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <textarea class="font-arial py-2 px-3 border border-gray-300 rounded-md w-full placeholder-gray-400" wire:model='message' placeholder="Leave us a few words" rows="5"></textarea>
                        @error('message')
                            <div class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="flex justify-center">
                        <button class="px-6 py-2 bg-secondary hover:bg-secondary/90 rounded-md text-white font-bold font-arial" type="submit">
                            Submit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>




   
    @include('modal.home-update-phone-company-modal')


    @if ($contactusStatus)
        @include('modal.contactus-update-image-modal')
       
    @endif
</div>
