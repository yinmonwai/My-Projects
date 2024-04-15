<div>
    <div class="w-full flex relative">
        <div class="w-1/2">
            <img class="w-full h-[40rem]"
                 src="{{ asset('storage/' . $this->homepageIntroduction()->intro_main_image_path) }}"
                 alt="intro section image" />
        </div>
        <div class="w-1/2 flex justify-center mt-10">
            <div class="w-96">
                <h3 class="text-slate-800 font-bold text-2xl my-3">{{ $this->homepageIntroduction()->intro_title }}</h3>
                <div class="w-14 h-1 bg-secondary my-3"></div>
                <h3 class="text-slate-800">{{ $this->homepageIntroduction()->intro_description }}</h3>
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
                            <p class="text-white text-md">{{ $obj->company_objective }}</p>
                        </div>
                        <div class="w-full h-full absolute left-0 top-0 rounded-lg bg-secondary opacity-50"></div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

</div>
</div>
