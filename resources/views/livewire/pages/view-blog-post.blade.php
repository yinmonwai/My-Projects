<div>
    <div class="w-[70%] mx-auto ">
        <div class="w-full mb-10 mt-5">
            <div class="w-full">
                @if ($this->post()->posts_image_path)
                    <img class="w-full h-96" src="{{ asset('storage/' . $this->post()->posts_image_path) }}"
                         alt="posts image">
                @else
                    <img class="w-full h-96" src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="default image" />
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
                        <span>{{ $this->post()->view }}</span>
                    </div>
                </div>
                <h1 class="font-bold text-2xl">{{ $this->post()->title }}</h1>
                <div class="my-3">
                    <span class="font-bold pr-3">Date</span><span
                          class="px-3">{{ \Carbon\Carbon::parse($this->post()->created_at)->format('M - d') }}</span><span
                          class="ps-5">/</span>
                    <span class="font-bold px-3">Posted by</span><span class="px-3">John Smith</span><span
                          class="ps-5">/</span>
                    <span class="font-bold px-3">Category</span><span
                          class="px-3">{{ $this->post()->blog_category->category_name }}</span>
                </div>
                <div class="w-full h-1 bg-gray-700 mt-5"></div>
            </div>
            <div>
                {!! $this->post()->description !!}
            </div>
        </div>
    </div>
</div>
