<div>
    <link href="{{ asset('assets/css/quill.snow.css') }}" rel="stylesheet" />
    <script src="{{ asset('assets/js/quill.js') }}"></script>

    <div class="h-full">
        <div class="flex w-full">
            <div class="w-1/5 py-2 px-2 border-r border-gray-400 bg-primary h-screen">
                <div class="ms-5">
                    @if ($this->homeCompanyContact()->company_logo)
                        <img class="w-20" src="{{ asset('storage/' . $this->homeCompanyContact()->company_logo) }}"
                             alt="default image" />
                    @else
                        <img class="w-14" src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="default image" />
                    @endif
                </div>
                <ul class="text-white mt-8">
                    <li class="ms-5 my-5">
                        <a href="{{ route('page@blogDasahboard') }}" wire:navigate>
                            <svg class="w-5 h-5 inline mr-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
                            </svg>
                            Trending Post</a>
                    </li>
                    <li class="ms-5 my-5">
                        <a class="" href="{{ route('page@blogposts') }}" wire:navigate>
                            <svg class="w-5 h-5 inline mr-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
                            </svg>
                            Blog Post</a>
                    </li>
                    <li class="ms-5 my-5">
                        <a class="text-white" href="{{ route('page@createCategories') }}" wire:navigate>
                            <svg class="w-5 h-5 inline mr-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                            </svg>
                            Create Category</a>
                    </li>
                    <li class="ms-5 my-5">
                        <a class="text-secondary" href="{{ route('page@createPosts') }}" wire:navigate>
                            <svg class="w-5 h-5 inline mr-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M7.5 7.5h-.75A2.25 2.25 0 0 0 4.5 9.75v7.5a2.25 2.25 0 0 0 2.25 2.25h7.5a2.25 2.25 0 0 0 2.25-2.25v-7.5a2.25 2.25 0 0 0-2.25-2.25h-.75m0-3-3-3m0 0-3 3m3-3v11.25m6-2.25h.75a2.25 2.25 0 0 1 2.25 2.25v7.5a2.25 2.25 0 0 1-2.25 2.25h-7.5a2.25 2.25 0 0 1-2.25-2.25v-.75" />
                            </svg>
                            Create Post</a>
                    </li>
                </ul>
            </div>
            <div class="w-4/5 py-5">
                <nav class="border-b border-gray-400 pb-5 px-10">
                    <h3 class="font-bold text-xl">Dennis Finance Blog</h3>
                </nav>
                <div class="w-[90%] mx-auto  mt-10">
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
                                @if ($this->blogPostsItem()->posts_image_path)
                                    <img class="w-60 rounded-lg"
                                         src="{{ asset('storage/' . $this->blogPostsItem()->posts_image_path) }}"
                                         alt="posts image">
                                @else
                                    <img src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="default">
                                @endif
                            </label>
                        @endif

                        <input class="hidden" id="uploadPhoto" type="file" wire:model='photo'>

                        <div class="w-full flex mt-5">
                            <input class="p-3 rounded-md w-1/2  border border-gray-500" type="text"
                                   wire:model='title' placeholder="create title" />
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
                </div>
                <div class="w-[90%] mx-auto">
                    <div class="mt-5">
                        <button class="px-4 py-3 bg-secondary rounded-lg text-white text-sm mr-2" type="button"
                                wire:click='UpdateDraft'>
                            Update
                        </button>
                        <button class="px-4 py-3 bg-primary rounded-lg text-white text-sm mr-2" type="button"
                                wire:click='save' wire:confirm='Are you sure want to save the blog post'>
                            Save
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        const quill = new Quill('#editor', {
            theme: 'snow'
        });
    </script>
</div>
