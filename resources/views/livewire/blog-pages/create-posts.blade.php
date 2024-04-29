<div>
    <link href="{{ asset('assets/css/quill.snow.css') }}" rel="stylesheet" />
    <script src="{{ asset('assets/js/quill.js') }}"></script>

    <div>
        <livewire:success-alert />
    </div>

    <div class="my-5">
        @if (isset($photo))
            <img class="w-1/2" src="{{ $photo->temporaryUrl() }}" alt="preview image">
        @else
            <div class="w-full rounded-lg h-56 border border-dotted border-gray-600 relative">
                <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 text-gray-600 ">
                    <label class="cursor-pointer" for="uploadPhoto">
                        <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 8.25H7.5a2.25 2.25 0 0 0-2.25 2.25v9a2.25 2.25 0 0 0 2.25 2.25h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25H15m0-3-3-3m0 0-3 3m3-3V15" />
                        </svg>
                    </label>
                </div>
            </div>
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
            </div>
        </div>
        @error('title')
            <div class="text-red-600">{{ $message }}</div>
        @enderror
        @error('categoryId')
            <div class="text-red-600">{{ $message }}</div>
        @enderror
        @error('photo')
            <div class="text-red-600">{{ $message }}</div>
        @enderror
        <div class="text-red-600 mt-2">{{ $message }}</div>
    </div>
    <div class="mt-5">
        <button class="px-4 py-3 bg-primary rounded-lg text-white text-sm" type="button" wire:click='saveDraft'>
            Save Draft
        </button>
    </div>
    <div class="my-5">
        <h3 class="text-2xl font-bold">Draft Posts</h3>
        <div class="w-12 h-1 bg-primary my-3"></div>
    </div>
    <div class="relative overflow-x-auto">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500  mt-5 shadow-lg">
            <thead class="text-xs  uppercase bg-primary text-white ">
                <tr>
                    <th class="px-6 py-3" scope="col">
                        No
                    </th>
                    <th class="px-6 py-3" scope="col">
                        Image
                    </th>
                    <th class="px-6 py-3" scope="col">
                        Category name
                    </th>
                    <th class="px-6 py-3" scope="col">
                        Title
                    </th>
                    <th class="px-6 py-3" scope="col">
                        Description
                    </th>
                    <th class="px-6 py-3" scope="col">
                        Action
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($this->blogPosts() as $item)
                    <tr class="bg-white border-b ">
                        <th class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap " scope="row">
                            {{ $loop->iteration }}
                        </th>
                        <td class="px-6 py-4">
                            <img class="w-44" src="{{ asset('storage/' . $item->posts_image_path) }}"
                                 alt="posts image">
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->category->category_name }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $item->title }}
                        </td>
                        <td class="px-6 py-4">
                            {{ strip_tags($item->description) }}
                        </td>
                        <td class="px-6 py-4 flex items-center pt-14">
                            <a class="text-secondary rounded-md mx-1"
                               href="{{ route('page@updatePosts', $item->id) }}">
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                     viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                            </a>
                            <button class="text-primary rounded-md mx-1" type="button"
                                    wire:click='save({{ $item->id }})'>
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                     viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M16.5 3.75V16.5L12 14.25 7.5 16.5V3.75m9 0H18A2.25 2.25 0 0 1 20.25 6v12A2.25 2.25 0 0 1 18 20.25H6A2.25 2.25 0 0 1 3.75 18V6A2.25 2.25 0 0 1 6 3.75h1.5m9 0h-9" />
                                </svg>
                            </button>
                            <button class="text-red-600 rounded-md mx-1" type="button"
                                    wire:click='deletePost({{ $item->id }})'>
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                     viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr class="bg-white border-b ">
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap text-lg text-center"
                            scope="row" colspan="3">
                            There is no posts data.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="my-10">
        {{ $this->blogPosts()->links(data: ['scrollTo' => false]) }}
    </div>

    <script>
        const quill = new Quill('#editor', {
            theme: 'snow'
        });
    </script>
</div>
