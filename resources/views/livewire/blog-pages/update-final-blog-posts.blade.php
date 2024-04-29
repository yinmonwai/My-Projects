<div>
    <link href="{{ asset('assets/css/quill.snow.css') }}" rel="stylesheet" />
    <script src="{{ asset('assets/js/quill.js') }}"></script>

    <div>
        <livewire:success-alert />
    </div>
    <div class="my-5">
        <h3 class="text-2xl font-bold">Posts</h3>
        <div class="w-12 h-1 bg-primary my-3"></div>
    </div>
    <div class="my-5">
        @if (isset($photo))
            <img class="w-60 rounded-lg" src="{{ $photo->temporaryUrl() }}" alt="preview image">
        @else
            <label for="uploadPhoto">
                @if ($this->finalBlogPostsItem()->posts_image_path)
                    <img class="w-1/2 rounded-lg"
                         src="{{ asset('storage/' . $this->finalBlogPostsItem()->posts_image_path) }}"
                         alt="posts image">
                @else
                    <img src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="default">
                @endif
            </label>
        @endif

        <input class="hidden" id="uploadPhoto" type="file" wire:model='photo'>

        <div class="w-full flex mt-5">
            <input class="p-3 rounded-md w-1/2  border border-gray-500" type="text" wire:model='title'
                   placeholder="create title" />
            <select class="p-3 rounded-md w-1/2 border border-gray-500 ms-10" wire:model='categoryId'>
                <option value="" selected>Choose category</option>
                @foreach ($this->categories() as $item)
                    <option value="{{ $item->id }}">{{ $item->category_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="my-5" wire:ignore>
            <div id="editor" x-data="{
                value: @entangle('description')
            }" x-on:input="value = $event.target.innerHTML">
                {!! $description !!}
            </div>
        </div>
        @error('title')
            <div class="text-red-600">{{ $message }}</div>
        @enderror
        @error('categoryId')
            <div class="text-red-600">{{ $message }}</div>
        @enderror
        <div class="text-red-600">{{ $message }}</div>
    </div>
    <div class="mt-5">
        <button class="px-4 py-3 bg-secondary rounded-lg text-white text-sm mr-2" type="button"
                wire:click='UpdateDraft'>
            Update
        </button>
        <button class="px-4 py-3 bg-primary rounded-lg text-white text-sm mr-2" type="button" wire:click='save'
                wire:confirm='Are you sure want to save the blog post'>
            Save
        </button>
    </div>

    <script>
        const quill = new Quill('#editor', {
            theme: 'snow'
        });
    </script>
</div>
