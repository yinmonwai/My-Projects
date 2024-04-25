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
            <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                    wire:click='updateMainImageModal'>
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                     stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                </svg>
            </button>
        </div>
    </div>

    <div class="w-[90%]  mx-auto flex justify-end my-5">
        <a href="{{ route('page@blogDasahboard') }}" class="px-4 py-3 rounded-lg bg-green-600 text-white text-sm mr-10 flex items-center" wire:navigate >Create Post
            <svg class="w-5 h-5 inline ms-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                 stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
            </svg>
        </a>
    </div>

    <div class="w-[90%] mx-auto flex my-10">
        <div class="w-2/3">
            <div class="w-full">
                <img class="w-full h-96" src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="default image" />
            </div>

            <div class="my-5">
                <h1 class="font-bold text-2xl">Lorem ipsum dolor sit amet consectetur</h1>
                <div class="my-3">
                    <span class="font-bold pr-5">Date</span><span class="px-5">February</span><span
                          class="ps-5">/</span>
                    <span class="font-bold px-5">Posted by</span><span class="px-5">John Smith</span><span
                          class="ps-5">/</span>
                    <span class="font-bold px-5">Category</span><span class="px-5">Blog fit</span>
                </div>
                <div class="w-full h-1 bg-gray-700 mt-5"></div>
            </div>
            <div>
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Quam ducimus rerum neque voluptate
                    deserunt? Adipisci dolores delectus suscipit, minima dolore ex neque nobis. Iure dolorum harum
                    consequuntur cumque repellendus aliquam?
                </p>
                <button class="uppercase px-4 py-3 rounded-md bg-primary text-white text-sm mt-7" type="button">see
                    more</button>
            </div>
        </div>
        <div class="w-1/3">
            <div class="w-[80%] mx-auto">
                <div class="relative w-full">
                    <input class="outline-none border-none focus:border focus:border-primary p-3 bg-gray-200 w-full rounded-lg placeholder:text-primary"
                           type="text" placeholder="Type key workd" />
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
                        <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                                wire:click='aboutusIntroModal'>
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                 stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                    </div>
                    <p>
                        Lorem ipsum dolor sit amet, consectetur adipisicing elit. Pariatur nobis voluptatem ratione
                        amet, corrupti, quae facilis blanditiis beatae eius reprehenderit accusantium totam cumque nulla
                        veritatis earum fugiat odio vitae perferendis.
                    </p>
                </div>
            </div>
        </div>
    </div>
    {{-- modal area --}}
    @include('modal.blog-update-image-modal')
    @include('modal.blog-update-aboutusintro-modal')
</div>
