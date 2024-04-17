<div>
    <div class="text-center font-bold text-2xl text-slate-800 text-slate-800 py-5">
        <h3>Our Team</h3>
    </div>
    <div class="flex justify-center my-5">
        <div class="flex">
            @foreach ($this->homePartaners() as $item)
                <img class="w-20 h-20 mx-10" src="{{ asset('storage/' . $item->partaners_image_path) }}" alt="partaners image" />
            @endforeach
        </div>
    </div>
</div>
