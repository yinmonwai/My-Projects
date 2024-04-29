<div>
    <div class="w-full h-52 relative">
        @if ($this->blog()?->main_image_path)
            <img class="w-full h-full object-cover" src="{{ asset('storage/' . $this->blog()?->main_image_path) }}"
                 alt="image path" />
        @else
            <img class="w-full h-full object-cover" src="{{ asset('defaultImage/defaultImage.jpg') }}"
                 alt="default image" />
        @endif
        <div class="absolute left-0 top-0 bg-black opacity-50 w-full h-full"></div>
        <div class="absolute left-1/2 top-1/2  z-10 -translate-x-1/2 -translate-y-1/2">
            <h1 class="text-2xl text-white font-bold italic">Blog</h1>
        </div>
        <div class="absolute right-16 top-5 z-30 text-white">
            @can('edit-settings')
                <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                        wire:click='updateMainImageModal'>
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                </button>
            @endcan
        </div>
    </div>

    <div class="w-[90%]  mx-auto flex justify-end my-5">
        @can('edit-settings')
            <a class="px-4 py-3 rounded-lg bg-green-600 text-white text-sm mr-10 flex items-center"
            href="{{ route('page@trendingPosts') }}" wire:navigate>Create Post
                <svg class="w-5 h-5 inline ms-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                </svg>
            </a>
        @endcan
    </div>

    <div class="w-[90%] mx-auto flex my-10">
        <div class="w-2/3">
            @forelse ($this->finalBlogPosts() as $item)
                <div class="w-full mb-10">
                    <div class="w-full">
                        @if ($item->posts_image_path)
                            <img class="w-full h-96" src="{{ asset('storage/' . $item->posts_image_path) }}"
                                 alt="posts image">
                        @else
                            <img class="w-full h-96" src="{{ asset('defaultImage/defaultImage.jpg') }}"
                                 alt="default image" />
                        @endif
                    </div>
                    <div class="my-5">
                        <div class="w-full flex justify-end ">
                            <div>
                                <svg class="w-6 h-6 inline mr-3" xmlns="http://www.w3.org/2000/svg" fill="none"
                                     viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                <span>{{ $item->view }}</span>
                            </div>
                        </div>
                        <h1 class="font-bold text-2xl">{{ $item->title }}</h1>
                        <div class="my-3">
                            <span class="font-bold pr-3">Date</span><span
                                  class="px-3">{{ \Carbon\Carbon::parse($item->created_at)->format('M - d') }}</span><span
                                  class="ps-5">/</span>
                            <span class="font-bold px-3">Posted by</span><span class="px-3">John Smith</span><span
                                  class="ps-5">/</span>
                            <span class="font-bold px-3">Category</span><span
                                  class="px-3">{{ $item->blog_category->category_name }}</span>
                        </div>
                        <div class="w-full h-1 bg-gray-700 mt-5"></div>
                    </div>
                    <div>
                        @if (strlen($item->description) > 500)
                            {!! Str::substr($item->description, 0, 500) !!} ...
                        @else
                            {!! $item->description !!}
                        @endif
                    </div>
                    <div class="mt-7">
                        <a class="uppercase px-4 py-3 rounded-md bg-primary text-white text-sm"
                           href="{{ route('page@viewBlogPosts', $item->id) }}"
                           wire:click='countView({{ $item->id }})' wire:navigate>see
                            more</a>
                    </div>
                </div>
            @empty
                <div class="">
                    <p class="text-2xl">There is no posts.</p>
                </div>
            @endforelse
            <div>
                {{ $this->finalBlogPosts()->links(data: ['scrollTo' => false]) }}
            </div>
        </div>

        <div class="w-1/3">
            <div class="w-[80%] mx-auto">
                <div class="relative w-full">
                    <input class="outline-none border-none focus:border focus:border-primary p-3 bg-gray-200 w-full rounded-lg placeholder:text-primary"
                           type="text" placeholder="Type key workd" wire:model='search' wire:keyup='searchBlog' />
                    <div class="absolute -right-[90%] top-[50%] -translate-y-3 w-full h-full">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </div>
                </div>
                <div class="my-5">
                    <div class="flex justify-between items-end my-5">
                        <h3 class="font-bold my-3 text-lg">About us</h3>
                        @can('edit-settings')
                            <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                                    wire:click='aboutusIntroModal'>
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                            </button>
                        @endcan
                    </div>
                    <p>
                        {{ $this->blog()->aboutus_description }}
                    </p>
                </div>

                <div>
                    <h3 class="italic font-bold">Popular posts</h3>
                    <div class="mt-2">
                        @forelse ($trendingPosts as $item)
                            <div class="w-full flex">
                                <div class="w-[40%]">
                                    <img class="w-32 h-32 rounded-lg my-5"
                                         src="{{ asset('storage/' . $item->posts_image_path) }}" alt="posts image" />
                                </div>
                                <div class="w-[60%] ">
                                    <div class="mt-5 ms-5">
                                        <h3 class="font-bold text-lg">{{ $item->title }}</h3>
                                    </div>
                                    <div class="text-sm ms-5 text-primary py-3">
                                        <svg class="w-5 h-5 inline mr-3" xmlns="http://www.w3.org/2000/svg" fill="none"
                                             viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                        </svg>
                                        <span>{{ \Carbon\Carbon::parse($item->created_at)->format("M d") }}</span>
                                    </div>
                                    <div class="ms-5 text-sm">
                                        @if (strlen($item->description) > 70)
                                            {!! Str::substr($item->description, 0, 70) !!}
                                        @else
                                            {!! $item->description !!}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="w-full">
                                <span>There is no trending posts</span>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="mt-10">
                    <h3 class="italic font-bold">Categories</h3>
                    <ul class="mt-2">
                        @forelse ($this->blogCategories() as $category)
                            <li class="py-3 border-b border-gray-400">
                                <button class="{{ $category->id == $categoryId ? 'text-primary' : '' }}"
                                        type="button" wire:click='chooseCategory({{ $category->id }})'>
                                    <span>
                                        <svg class="w-6 h-6 inline mr-2" xmlns="http://www.w3.org/2000/svg"
                                             fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                             stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                        </svg>
                                    </span>
                                    {{ $category->category_name }}
                                </button>
                            </li>
                        @empty
                            <li class="">There is no category.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
    {{-- modal area --}}
    @include('modal.blog-update-image-modal')
    @include('modal.blog-update-aboutusintro-modal')
</div>
