<div>
    <div class="bg-primary flex items-center justify-between px-5 py-3">
        {{-- <div class="flex items-center">
             <div class="flex items-center">
                <span class="text-white text-sm mx-3 font-arial flex items-center justify-center gap-1">
                    <svg class="w-5 h-5 text-secondary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                    </svg>
                    @if ($this->companyContactInfo()?->phone_number)
                        <span>{{ $this->companyContactInfo()->phone_number }}</span>
                    @else
                        <span>Phone number is not add</span>
                    @endif
                </span>
                @can('edit-settings')
                    <button class="text-white bg-secondary rounded-md p-2 mr-3" type="button"
                            wire:click='updatePhoneModal'>
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>
                    </button>
                @endcan
            </div> 

            <div class="flex items-center">
                <span class="text-white text-sm mx-3 font-arial flex items-center justify-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 13.5h3.86a2.25 2.25 0 0 1 2.012 1.244l.256.512a2.25 2.25 0 0 0 2.013 1.244h3.218a2.25 2.25 0 0 0 2.013-1.244l.256-.512a2.25 2.25 0 0 1 2.013-1.244h3.859m-19.5.338V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 0 0-2.15-1.588H6.911a2.25 2.25 0 0 0-2.15 1.588L2.35 13.177a2.25 2.25 0 0 0-.1.661Z" />
                      </svg>
                      
                    @if ($this->companyContactInfo()?->email)
                        <span>{{ $this->companyContactInfo()->email }}</span>
                    @else
                        <span>Email is not add</span>
                    @endif
                </span>
                @can('edit-settings')
                    <button class="text-white bg-secondary rounded-md p-2 mr-3" type="button"
                            wire:click='updateEmailModal'>
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>
                    </button>
                @endcan
            </div> 
             <div class="flex items-center">
                <span class="text-white text-sm mx-3 font-arial flex items-center gap-1">
                    <svg class="w-5 h-5 text-secondary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    @if ($this->companyContactInfo()?->working_hour)
                        <span>{{ $this->companyContactInfo()->working_hour }}</span>
                    @else
                        <span>Working hour is not added</span>
                    @endif
                </span>
                @can('edit-settings')
                    <button class="text-white bg-secondary rounded-md p-2 mr-3" type="button"
                            wire:click='updateWorkingHourModal'>
                        <svg class="w-5 h-5 text-secondary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>
                    </button>
                @endcan
            </div> 
             <div class="flex items-center">
                <span class="text-white text-sm mx-3 font-arial flex items-center justify-center gap-1">
                    <svg class="w-5 h-5 text-secondary" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>
                    @if ($this->companyContactInfo()?->address)
                        <span>{{ $this->companyContactInfo()->address }}</span>
                    @else
                        <span>Address is not added</span>
                    @endif
                </span>
                @can('edit-settings')
                    <button class="text-white bg-secondary rounded-md p-2 mr-3" type="button"
                            wire:click='updateAddressModal'>
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>
                    @endcan
                </button>
            </div>  
        </div> --}}
        <div class="text-white mr-3 flex items-left">
            <div class="flex gap-3 items-center font-arial text-sm mr-3 text-secondary">
                <a href="#" class="text-white hover:text-white/80">Construction & Development</a> |
                <a href="#" class="text-white hover:text-white/80">Home & Investment Loans</a> |
                <a href="#" class="text-white hover:text-white/80">Commercial & Asset Finance</a>|
                <a href="#" class="text-white hover:text-white/80">Private Debt & Equity</a>|
                <a href="#" class="text-white hover:text-white/80">Second Mortgages &
                Caveat Loans</a>
            </div>
        </div>
            {{-- <div class="mr-3">
                <i class="mx-1 fa-brands fa-facebook text-white hover:text-white/80"></i>
                <i class="mx-1 fa-brands fa-square-instagram text-white hover:text-white/80"></i>
                <i class="mx-1 fa-brands fa-linkedin text-white hover:text-white/80"></i>
                <i class="mx-1 fa-brands fa-youtube text-white hover:text-white/80"></i>
            </div>

            @can('edit-settings')
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <button type="submit" class="">Logout</button>
                </form>
            @endcan --}}

            <div class="flex justify-end items-center gap-3 mr-3">
                <!-- Social Media Icons -->
                <div class="flex gap-2">
                    <a href="https://www.linkedin.com/company/105610134/admin/dashboard/"><i class="mx-1 fa-brands fa-linkedin text-white hover:text-white/80"></i></a>
                    <a href="https://x.com/FinanceDe91011" target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-x-twitter mx-1 text-white hover:text-white/80"></i>
                    </a>
                    
                    
                    <a href="https://business.facebook.com/latest/home?business_id=1142158241036184&asset_id=536202156245324" target="_blank" rel="noopener noreferrer">
                        <i class="mx-1 fa-brands fa-facebook text-white hover:text-white/80"></i>
                    </a>
                    
                    <a href="https://www.instagram.com/dennis_finance_solution/"><i class="mx-1 fa-brands fa-square-instagram text-white hover:text-white/80"></i></a>
                   
                    {{-- <i class="mx-1 fa-brands fa-youtube text-white hover:text-white/80"></i> --}}
                </div>
            
                <!-- Logout Form -->
                @can('edit-settings')
                    <form action="{{ route('logout') }}" method="post" class="flex">
                        @csrf
                        <button type="submit" class="text-white hover:text-white/80">Logout</button>
                    </form>
                @endcan
            </div>
            
        
    </div>
    {{-- {{ auth()->user() }} --}}
    {{-- <nav class="px-2 py-2 flex items-center justify-between"> --}}
       
        <nav class="relative bg-white p-4 overflow-visible ">
            <div class="container mx-auto  flex justify-between items-center">
                <div >
                    <div class="absolute left-0 w-56 bg-white shadow-lg border border-gray-100 p-2 z-50 rounded-lg">  
            {{-- <a href="{{ route('page@home') }}" class="relative block px-4 py-2 hover:bg-blue-100">
              <img class="w-56 h-auto ml-2" src="{{ asset('assets/images/dennis_logo1.png') }}" alt="logo image" />
            </a> --}}
            {{-- <a href="{{ route('page@home') }}" class="block hover:bg-blue-100">
                <img class="w-56 h-auto ml-2 shadow-lg" 
                     src="{{ asset('assets/images/dennis_logo1.png') }}" 
                     alt="logo image" />
            </a> --}}
            <a href="{{ route('page@home') }}" class="block hover:bg-blue-100">
                <img class="w-56 h-auto shadow-lg -mt-9" 
                     src="{{ asset('assets/images/dennis_logo1.png') }}" 
                     alt="logo image" />
            </a>
            
            
                    </div>
                </div>
            <div class="text-white text-lg"> <a class="text-primary font-arial mx-2 {{ Route::currentRouteName('page@home') == 'page@home' ? 'font-bold border-b-2 border-primary pb-3' : '' }} "
                href="{{ route('page@home') }}">Home</a>
             <a class="text-primary font-arial mx-2 {{ Route::currentRouteName('page@solution') == 'page@solution' ? 'font-bold border-b-2 border-primary pb-3' : '' }}"
                 href="{{ route('page@solution') }}">Solutions</a>
             <a class="text-primary font-arial mx-2 {{ Route::currentRouteName('page@aboutus') == 'page@aboutus' ? 'font-bold border-b-2 border-primary pb-3' : '' }}"
                href="{{ route('page@aboutus') }}">About</a>
             <a class="text-primary font-arial mx-2 {{ Route::currentRouteName('page@newsInsights') == 'page@newsInsights' ? 'font-bold border-b-2 border-primary pb-3' : '' }}"
                href="{{ route('page@newsInsights') }}">News & Insights</a>
             <a class="text-primary font-arial mx-2 {{ Route::currentRouteName('page@toolsAndResources') == 'page@toolsAndResources' ? 'font-bold border-b-2 border-primary pb-3' : '' }}"
                href="{{ route('page@toolsAndResources') }}">Tools & Resources</a>
             {{-- <a class="text-primary font-arial mx-2 {{ Route::currentRouteName('page@ourteam') == 'page@ourteam' ? 'font-bold border-b-2 border-primary pb-3' : '' }}"
                href="{{ route('page@ourteam') }}">Our Team</a> --}}
             {{-- <a class="text-primary font-arial mx-2 {{ Route::currentRouteName('page@partaners') == 'page@partaners' ? 'font-bold border-b-2 border-primary pb-3' : '' }}"
                href="{{ route('page@partaners') }}">Partners & Associates</a> --}}
             {{-- <a class="text-primary font-arial mx-2 {{ Route::currentRouteName('page@ourServices') == 'page@ourServices' ? 'font-bold border-b-2 border-primary pb-3' : '' }}"
                href="{{ route('page@ourServices') }}">Our Services</a>
             <a class="text-primary font-arial mx-2 {{ Route::currentRouteName('page@blog') == 'page@blog' ? 'font-bold border-b-2 border-primary pb-3' : '' }}"
                href="{{ route('page@blog') }}">Blog</a>
             <a class="text-primary font-arial mx-2 {{ Route::currentRouteName('page@community') == 'page@community' ? 'font-bold border-b-2 border-primary pb-3' : '' }}"
                href="{{ route('page@community') }}">Community</a> --}}
             <a class="text-primary font-arial mx-2 {{ Route::currentRouteName('page@contactus') == 'page@contactus' ? 'font-bold border-b-2 border-primary pb-3' : '' }}"
                href="{{ route('page@contactus') }}">Contact Us</a>
                @can('edit-settings')
                     <span class="relative">
                         <button class="mx-5 text-primary" type="button" wire:click='showHideInbox'>
                             <svg class="w-6 h-6 inline" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                 <path stroke-linecap="round" stroke-linejoin="round"
                                     d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                             </svg>
                         </button>
                         <span
                             class=" w-5 h-w-5 rounded-full bg-red-600 absolute right-4 -top-3 text-white flex justify-center text-sm">{{ $this->contactForm()->count() }}</span>
                         @if ($inboxStatus)
                             <div
                                 class="w-80 py-10 bg-white shadow-lg border border-gray-400 absolute right-0 top-9 z-40 p-5 rounded-md overflow-auto">
                                  {{-- <div class="flex w-1/6 justify-between">
                                     <button type="button" wire:click='closeInbox'>
                                          <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                             viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                             <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                         </svg> 
                                     </button>
                                 </div>  --}}
                                 <div class="flex justify-end w-1/3">
                                    <button type="button" wire:click='closeInbox' 
                                        class="bg-gray-500 text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80">
                                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                             viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                             <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                         </svg> 
                                    </button>
                                </div>
                                
                                 @forelse ($this->contactForm() as $item)
                                     <div>
                                         {{-- <h3 class="font-bold text-lg">
                                            {{ $item->subject }} 
                                        </h3> --}}
                                        <div class="flex justify-between items-center mt-5">
                                            <p class="mr-5 text-gray-800">{{ $item->subject }}</p>
                                        </div>
                                         {{-- <span class="text-sm pt-1 italic block mt-3">
                                             <svg class="w-4 h-4 inline" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                 <path stroke-linecap="round" stroke-linejoin="round"
                                                     d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                                             </svg>
                                             {{ $item->first_name }} {{ $item->last_name }}
                                         </span> --}}
                                         <div class="flex justify-between items-center mt-5">
                                            <p class="mr-5 text-gray-800">
                                                <span class="text-sm pt-1 italic block mt-3">
                                                <svg class="w-4 h-4 inline" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                 <path stroke-linecap="round" stroke-linejoin="round"
                                                     d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                                             </svg>{{ $item->first_name }} {{ $item->last_name }}</p></span>
                                        </div>


                                         {{-- <span class="text-lg pt-1 italic block">
                                             <svg class="w-4 h-4 inline" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                 <path stroke-linecap="round" stroke-linejoin="round"
                                                     d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                             </svg>
                                             {{ $item->phone_number }}
                                         </span> --}}
                                         <div class="flex justify-between items-center mt-5">
                                            <p class="mr-5 text-gray-800">
                                                <span class="text-sm pt-1 italic block"><svg class="w-4 h-4 inline" xmlns="http://www.w3.org/2000/svg" fill="none"
                                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                            </svg>{{ $item->phone_number }}</p></span>
                                        </div>
                                     <div class="flex justify-between items-center mt-5">
                                         <p class="mr-5 text-gray-800">{{ $item->message }}</p>
                                     </div><br>
                                     @can('edit-settings')
                                     <div class="flex w-1/6 justify-between">
                                     <button class="bg-red-500 text-white px-2 py-2 rounded shadow-lg hover:bg-opacity-80"
                                         wire:click="deleteTeamMember({{ $item->id }})">
                                         <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                                             <path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z" clip-rule="evenodd" />
                                         </svg>
                                     </button>
                                 </div>
                                 @endcan
                                         @if (!$loop->last)
                                             <div class="w-full h-1 bg-secondary my-3"></div>
                                         @endif
                                         
                                 </div>
                         @if ($confirmDelete)
                             <div class="fixed inset-0 flex items-center justify-center bg-gray-500 bg-opacity-50">
                                 <div class="bg-white p-6 rounded-lg shadow-lg">
                                     <h3 class="text-xl font-semibold text-black">Are you sure you want to delete?</h3>
                                     <br>
                                     <div class="flex justify-between mr-3">
                                         <button wire:click="cancelDeletion"
                                             class="bg-gray-500 text-white  px-4 py-2 rounded">Cancel</button>
                                         <button wire:click="confirmDeletion"
                                             class="bg-red-500 text-white px-4 py-2 rounded">Delete</button>
                                     </div>
                                 </div>
                             </div>
                         @endif 
                                 @empty
                                     <div>
                                         <span>There is no inbox</span>
                                     </div>
                                 @endforelse
                                 <div class="mt-5">
                                     {{ $this->contactForm()->links(data: ['scrollTo' => false]) }}
                                 </div>
                             </div>
 
                         @endif
                     </span>
                @endcan</div>
            
        </div>
    </nav>

   
    {{-- @include('modal.home-update-image-company-modal') --}}
    @include('modal.home-update-phone-company-modal')
    {{-- @include('modal.home-update-email-modal')
    @include('modal.home-update-address-modal')
    @include('modal.home-update-workinghour-company') --}}
</div>
