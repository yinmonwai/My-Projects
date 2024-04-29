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
            <h1 class="text-2xl text-white font-bold italic">Contact us</h1>
        </div>
        <div class="absolute right-16 top-5 z-30 text-white">
            @can('edit-settings')
                <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button" wire:click='contactusModal'>
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                </button>
            @endcan
        </div>
    </div>
    <div class="bg-contactus-primary w-full p-10 flex relative">
        <div class="w-1/2 ms-20 relative z-10">
            <iframe class="rounded-lg"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3819.7360906949752!2d96.16916177381398!3d16.789800619747947!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1ec937b030c3d%3A0xfb239654e6259ba2!2sUnity%20IT%20Solution%20Provider%20Co.%2C%20Ltd.!5e0!3m2!1sen!2smm!4v1713945755971!5m2!1sen!2smm"
                    style="border:0;" width="500" height="400" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <div class="w-1/2 ">
            <div class="my-10">
                <div>
                    <h3 class="text-contactus-secondary font-bold italic text-2xl my-3">Visit</h3>
                    <h4 class="text-contactus-secondary font-bold text-lg my-3">Opening Hour</h4>
                    <span
                          class="text-contactus-secondary">{{ $this->companyContactInfo()->working_hour ? $this->companyContactInfo()->working_hour : 'Working hour is not added' }}</span>
                </div>
                <div>
                    <h4 class="text-contactus-secondary font-bold text-lg my-3">Address</h4>
                    <span
                          class="text-contactus-secondary">{{ $this->companyContactInfo()->address ? $this->companyContactInfo()->address : 'Address is not added' }}</span>
                </div>
                <div>
                    <h4 class="text-contactus-secondary font-bold text-lg my-3">Phone</h4>
                    <span
                          class="text-contactus-secondary">{{ $this->companyContactInfo()->phone_number ? $this->companyContactInfo()->phone_number : 'Phone number is not added' }}</span>
                </div>
            </div>
        </div>
        <div>
            <img class="absolute left-0 bottom-0 w-full" src="{{ asset('assets/images/wave.png') }}" alt="wave" />
        </div>
    </div>
    <div class="bg-contactus-secondary py-10">
        <div class="text-center text-white font-bold pt-10 pb-5 text-2xl">
            <h3>Get in touch</h3>
        </div>
        <div class="w-full flex justify-center">
            <div class=" w-[60%] ">
                <div>
                    <livewire:success-alert />
                </div>
                <form action="" wire:submit.prevent='submitContactForm'>
                    <div class="w-full flex">
                        <div class="w-1/2 flex justify-end">
                            <input class="py-4 px-3 border border-gray-600 rounded-md w-full placeholder:text-contactus-secondary my-5 mr-4"
                                   type="text" wire:model='firstName' placeholder="First name" />
                        </div>
                        <div class="w-1/2">
                            <input class="py-4 px-3 border border-gray-600 rounded-md w-full placeholder:text-contactus-secondary my-5"
                                   type="text" wire:model='lastName' placeholder="Last name" />
                        </div>
                    </div>
                    @error('firstName')
                        <div class="w-full bg-red-300 rounded-md py-2 px-3 my-3">
                            {{ $message }}
                        </div>
                    @enderror
                    @error('lastName')
                        <div class="w-full bg-red-300 rounded-md py-2 px-3 my-33">
                            {{ $message }}
                        </div>
                    @enderror
                    <div class="w-full flex justify-center">
                        <input class="py-4 px-3 border border-gray-600 rounded-md w-full placeholder:text-contactus-secondary my-5"
                               type="text" wire:model='phoneNumber' placeholder="Phone number" />
                    </div>
                    @error('phoneNumber')
                        <div class="w-full bg-red-300 rounded-md py-2 px-3">
                            {{ $message }}
                        </div>
                    @enderror
                    <div class="w-full flex justify-center">
                        <input class="py-4 px-3 border border-gray-600 rounded-md w-full placeholder:text-contactus-secondary my-5"
                               type="text" wire:model='subject' placeholder="Subject" />
                    </div>
                    @error('subject')
                        <div class="w-full bg-red-300 rounded-md py-2 px-3">
                            {{ $message }}
                        </div>
                    @enderror
                    <div class="w-full flex justify-center">
                        <textarea class="py-4 px-3 border border-gray-600 rounded-md w-full placeholder:text-contactus-secondary my-5"
                                  type="text" wire:model='message' placeholder="Your message" rows="5" cols="10"></textarea>
                    </div>
                    @error('message')
                        <div class="w-full bg-red-300 rounded-md py-2 px-3 mb-3">
                            {{ $message }}
                        </div>
                    @enderror
                    <div class="w-[100] flex justify-end">
                        <button class="px-4 py-3 bg-contactus-primary rounded-md text-contactus-secondary font-bold"
                                type="submit">
                            Submit Form
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
        @include('modal.contactus-update-image-modal')
</div>
