<div>
    <div class="my-10">
        <div class="text-center font-bold text-2xl text-slate-800 my-5">
            <h3>About us</h3>
        </div>
        <div class="flex">
            @foreach ($this->homeAboutus() as $key => $item)
                <div class="w-1/3 flex justify-center ms-10">
                    <div class="w-80 text-slate-800 flex">
                        <i class="@foreach ($iconsClass as $iconKey => $icon)
                            @if ($key == $iconKey)
                                {{ $icon }}
                            @endif
                        @endforeach mt-2"></i>
                        <div class="ms-5">
                            @if ($titleStatus && $id == $item->id)
                                <input class="border border-gray-600 py-2 text-xl font-bold text-slate-800 w-full px-2"
                                       wire:model='title' wire:keydown.enter='updateTitle' />
                            @else
                                <h3 class="text-xl font-bold pb-3" wire:click='openEditModeTitle({{ $item->id }})'>{{ $item->aboutus_title }}</h3>
                            @endif

                            @if ($desStatus && $id == $item->id)
                                <textarea class="border border-gray-600 py-2 text-slate-800 w-full px-2"
                                       wire:model='description' wire:keydown.enter='updateDes' rows="5" cols="10"></textarea>
                            @else
                                <p class="text-slate-800" wire:click='openEditModeDes({{ $item->id }})'>{{ $item->aboutus_descrption }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
