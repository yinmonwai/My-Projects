<div>
    <div class="w-full flex relative">
        <div class="w-1/2 relative">
            @if ($this->homePageIntroduction()?->intro_main_image_path)
                <img class="w-full h-[45rem]"
                     src="{{ asset('storage/' . $this->homepageIntroduction()?->intro_main_image_path) }}"
                     alt="intro section image" />
            @else
                <img class="w-full h-[45rem]" src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="default image">
            @endif
            <div class="absolute right-5 top-5 z-30 text-primary">
                @can('edit-settings')
                    <button class="bg-secondary  w-10 h-10 flex justify-center items-center rounded-lg text-white focus:ring-seconbg-secondary"
                            type="button" wire:click='openModal'>
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>
                    </button>
                @endcan
            </div>
        </div>
         <div class="w-1/2 flex justify-center mt-10 relative">
            <div class="w-96">
                <h3 class="text-slate-800 font-bold text-2xl my-3 font-arial" wire:click='openTitleStatus'>
                    {{ $this->homepageIntroduction()?->intro_title ? $this->homepageIntroduction()->intro_title : 'Title is not added.' }}
                </h3>
                <div class="w-14 h-1 bg-secondary my-3"></div>
                <h3 class="text-slate-800 mb-5 font-arial">
                    {{ $this->homepageIntroduction()?->intro_description ? $this->homepageIntroduction()->intro_description : 'Description is not added.' }}
                </h3>
                <div class="absolute right-16 -top-5  z-30 text-primary ">
                    @can('edit-settings')
                        <button class="bg-transparent border border-primary w-10 h-10 flex justify-center items-center rounded-lg hover:bg-primary hover:text-white"
                                type="button" wire:click='openTextModal'>
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                 stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                    @endcan
                </div>
                {{-- <a class="text-gray-700 font-bold font-arial" href="">
                    <span>Learn More <svg class="w-6 h-6 inline" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                             fill="currentColor">
                            <path fill-rule="evenodd"
                                  d="M16.72 7.72a.75.75 0 0 1 1.06 0l3.75 3.75a.75.75 0 0 1 0 1.06l-3.75 3.75a.75.75 0 1 1-1.06-1.06l2.47-2.47H3a.75.75 0 0 1 0-1.5h16.19l-2.47-2.47a.75.75 0 0 1 0-1.06Z"
                                  clip-rule="evenodd" />
                        </svg></span>
                </a> --}}
            </div>
        </div> 
        {{-- <div class="absolute left-1/2 top-1/3 -translate-x-1/2 translate-y-20 z-10">
            <div class="flex">
                @foreach ($this->homepageObjective() as $obj)
                    <div class="w-80 h-64  mx-5 relative mt-10">
                        @if ($obj->company_obj_image_path)
                            <img class="w-full h-full rounded-lg"
                                 src="{{ asset('storage/' . $obj->company_obj_image_path) }}"
                                 alt="objective image path" />
                        @else
                            <img class="w-full h-full rounded-lg" src="{{ asset('defaultImage/defaultImage.jpg') }}"
                                 alt="default image">
                        @endif
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 z-10 px-3">
                            <span class="text-white text-2xl font-bold font-arial">0{{ $obj->id }}</span>
                            <p class="text-white text-md font-arial" wire:click='editCompanyObjective({{ $obj->id }})'>
                                {{ $obj->company_objective }}</p>
                        </div>

                        <div class="w-full h-full absolute left-0 top-0 rounded-lg bg-secondary opacity-50"></div>

                        <div class="absolute right-5 top-5 z-30 text-primary">
                            @can('edit-settings')
                                <button class="bg-primary  w-10 h-10 flex justify-center items-center rounded-lg text-white focus:ring-primary"
                                        type="button" wire:click='openObjModal({{ $obj->id }})'>
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                         viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                    </svg>
                                </button>
                            @endcan
                        </div>
                    </div>
                @endforeach
            </div>
        </div> --}}
    </div> 

    {{-- modal section --}}
    @include('modal.home-introduction-modal')
    @include('modal.home-objective-modal')
    @include('modal.home-intro-text-modal')
</div>
