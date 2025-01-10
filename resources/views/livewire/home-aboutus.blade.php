 <div>
    <div class="my-10">
        {{-- <div class="text-center font-arial font-bold text-2xl text-slate-800 mt-5 mb-3">
             <h3>About Us</h3> 
        </div> --}}
        {{-- <div class="flex justify-center">
            <div class="w-14 h-1 bg-secondary "></div>
        </div> --}}
        {{-- <div class="flex mt-10">
             @foreach ($this->homeAboutus() as $key => $item)
                <div class="w-1/3 flex justify-center ms-10 relative font-arial">
                    <div class="w-80 text-slate-800 flex">
                        <i
                           class="text-2xl @foreach ($iconsClass as $iconKey => $icon)
                            @if ($key == $iconKey)
                                {{ $icon }}
                            @endif @endforeach mt-2"></i>
                        <div class="ms-5 pt-2">
                            <h3 class="text-xl font-bold pb-3" >
                                {{ $item->aboutus_title }}</h3>
                            <p class="text-slate-800">
                                {{ $item->aboutus_descrption }}</p>
                        </div>
                    </div>
                    <div class="absolute right-5 -top-5  z-30 text-primary">
                        @can('edit-settings')
                            <button class="bg-transparent border border-primary w-10 h-10 flex justify-center items-center rounded-lg hover:bg-primary hover:text-white"
                                    type="button" wire:click='openModal({{ $item->id }})'>
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                            </button>
                        @endcan
                    </div>
                </div>
            @endforeach 
        </div> --}}
    </div>
     {{-- @include('modal.home-aboutus-modal')  --}}
</div>  
