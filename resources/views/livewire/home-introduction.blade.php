<div>
    <div class="w-full flex relative">
        <div class="w-1/2">
            <img class="w-full h-[40rem]"
                 src="{{ asset('storage/' . $this->homepageIntroduction()->intro_main_image_path) }}"
                 alt="intro section image" wire:click='openModal' />
        </div>
        <div class="w-1/2 flex justify-center mt-10">
            <div class="w-96">
                @if ($titleStatus)
                    <input class="border border-gray-600 py-2 text-2xl font-bold text-slate-800 w-full px-2"
                           wire:model='title' wire:keydown.enter='updateTitle' />
                @else
                    <h3 class="text-slate-800 font-bold text-2xl my-3" wire:click='openTitleStatus'> {{ $title }}
                    </h3>
                @endif

                @if ($desStatus)
                    <textarea class="border border-gray-600 py-2  text-slate-800 w-full px-2" wire:model='description'
                              wire:keydown.enter='updateDescription' rows="5" cols="10"></textarea>
                @else
                    <h3 class="text-slate-800" wire:click='openDes'>{{ $description }}</h3>
                @endif

                <div class="w-14 h-1 bg-secondary my-3"></div>
            </div>
        </div>
        <div class="absolute left-1/2 top-1/3 -translate-x-1/2 translate-y-20 z-10">
            <div class="flex">
                @foreach ($this->homepageObjective() as $obj)
                    <div class="w-72 h-72  mx-10 relative mt-10">
                        <img class="w-full h-full rounded-lg"
                             src="{{ asset('storage/' . $obj->company_obj_image_path) }}" alt="objective image path" />
                        <div class="absolute left-0 top-1/2 -translate-y-1/2 z-10 px-3">
                            <span class="text-white text-2xl font-bold">0{{ $obj->id }}</span>

                            @if ($companyObjectiveStatus && $homeObjectiveId == $obj->id)
                                <input class="border border-gray-600 py-2 text-md text-slate-800 w-full px-2"
                                       wire:model='companyObjective' wire:keydown.enter='updateCompanyObjective' />
                            @else
                                <p class="text-white text-md" wire:click='editCompanyObjective({{ $obj->id }})'>
                                    {{ $obj->company_objective }}</p>
                            @endif
                        </div>
                        <div class="w-full h-full absolute left-0 top-0 rounded-lg bg-secondary opacity-50"
                             wire:click='uploadObjImg({{ $obj->id }})'></div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- modal section --}}
    @include('modal.home-introduction-modal')
    @include('modal.home-objective-modal')
</div>
