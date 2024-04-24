<div>
    <div class="bg-primary flex items-center justify-between px-5 py-3">
        <div class="flex items-center">
            <div class="flex items-center">
                <span class="text-white text-sm mx-3">
                    <svg class="w-5 h-5 inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                    </svg>
                    @if ($this->companyContactInfo()->phone_number)
                        <span class="px-3">{{ $this->companyContactInfo()->phone_number }}</span>
                    @else
                        <span class="px-3">Phone number is not add</span>
                    @endif
                </span>
                <button class="text-white bg-secondary rounded-md p-2 mr-3" type="button"
                        wire:click='updatePhoneModal'>
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                </button>
            </div>
            <div class="flex items-center">
                <span class="text-white text-sm mx-3">
                    <svg class="w-5 h-5 inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    @if ($this->companyContactInfo()->working_hour)
                        <span>{{ $this->companyContactInfo()->working_hour }}</span>
                    @else
                        <span>Mon - Fri (9AM to 6PM)</span>
                    @endif
                </span>
                <button class="text-white bg-secondary rounded-md p-2 mr-3" type="button"
                        wire:click='updateWorkingHourModal'>
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                </button>
            </div>
        </div>
        <div class="text-white mr-3">
            <i class="mx-1 fa-brands fa-facebook"></i>
            <i class="mx-1 fa-brands fa-square-instagram"></i>
            <i class="mx-1 fa-brands fa-linkedin"></i>
            <i class="mx-1 fa-brands fa-youtube"></i>
        </div>
    </div>
    <nav class="px-5 py-3 flex items-center justify-between">
        <div class="flex items-center">
            <a href="{{ route('page@home') }}">
                @if ($this->companyContactInfo()->company_logo)
                    <img class="w-16" src="{{ asset('storage/' . $this->companyContactInfo()->company_logo) }}"
                         alt="logo image" />
                @else
                    <img class="w-16" src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="default" />
                @endif
            </a>
            <button class="text-white bg-secondary rounded-md p-2 mx-3 mt-3" type="button"
                    wire:click='updateImageModal'>
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                </svg>
            </button>
        </div>
        <div>
            <a class="text-primary mx-2" href="{{ route('page@home') }}" >Home</a>
            <a class="text-primary mx-2" href="{{ route('page@aboutus') }}" wire:navigate>About us</a>
            <a class="text-primary mx-2" href="{{ route('page@ourteam') }}" wire:navigate>Our Team</a>
            <a class="text-primary mx-2" href="{{ route('page@partaners') }}" wire:navigate>Partners & Associates</a>
            <a class="text-primary mx-2" href="{{ route('page@ourServices') }}" wire:navigate>Our Services</a>
            <a class="text-primary mx-2" href="" wire:navigate>Blog</a>
            <a class="text-primary mx-2" href="{{ route('page@community') }}" wire:navigate>Commnnity</a>
            <a class="text-primary mx-2" href="" wire:navigate>Contacts</a>
        </div>
    </nav>

    {{-- modal area --}}
    @include('modal.home-update-image-company-modal')
    @include('modal.home-update-phone-company-modal')
    @include('modal.home-update-workinghour-company')
</div>
