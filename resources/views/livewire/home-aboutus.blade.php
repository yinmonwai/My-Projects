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
                            <h3 class="text-xl font-bold pb-3">{{ $item->aboutus_title }}</h3>
                            <p>{{ $item->aboutus_descrption }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
