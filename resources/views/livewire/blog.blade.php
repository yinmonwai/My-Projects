<div>
    <div class="text-2xl font-bold ms-20 my-5 font-arial">
        <h3>Latest News</h3>
    </div>
    @forelse ($this->finalBlogPosts as $item)
        <div class="w-full mt-3 mx-auto ps-20">
            <div class="w-full flex">
                <div class="w-1/5">
                    <img class="w-32 h-32 rounded-lg my-5" src="{{ asset('storage/' . $item->posts_image_path) }}"
                         alt="posts image" />
                </div>
                <div class="w-2/5 ps-10">
                    <div class="mt-5 ms-5">
                        <h3 class="font-bold text-xl font-arial">{{ $item->title }}</h3>
                    </div>
                    <div class="ms-5 text-md mt-5 font-arial">
                        @if (strlen($item->description) > 70)
                            {!! Str::substr($item->description, 0, 70) !!}
                        @else
                            {!! $item->description !!}
                        @endif
                    <div class="text-sm text-secondary font-bold py-1 mt-3">
                        <svg class="w-4 h-4 inline mr-3" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                        </svg>
                        <span>{{ \Carbon\Carbon::parse($item->created_at)->format('M d') }}</span>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="w-full ps-20 font-arial">
            <span>There is no trending posts</span>
        </div>
    @endforelse

    <div class="w-full flex justify-center mt-5">
        <button class="font-arial mx-3 px-4 py-3 bg-secondary rounded-lg focus:border-secondary focus:ring-secondary text-white" type="button">
            See More
        </button>
    </div>
</div>
