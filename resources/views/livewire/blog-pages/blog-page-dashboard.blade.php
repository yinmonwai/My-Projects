<div>
    <div>
        <div class="flex w-full h-screen">
            <div class="w-1/5 py-2 px-2 border-r border-gray-400 bg-primary">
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
                        <a class="text-secondary" href="{{ route('page@blogDasahboard') }}" wire:navigate>
                            <svg class="w-5 h-5 inline mr-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
                            </svg>
                            Trending Post</a>
                    </li>
                    <li class="ms-5 my-5">
                        <a class="" href="{{ route('page@blogposts') }}" wire:navigate>
                            <svg class="w-5 h-5 inline mr-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                 stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                            Blog Post</a>
                    </li>
                    <li class="ms-5 my-5">
                        <a href="{{ route('page@createCategories') }}" wire:navigate>
                            <svg class="w-5 h-5 inline mr-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                            </svg>
                            Create Category</a>
                    </li>
                    <li class="ms-5 my-5">
                        <a href="{{ route('page@createPosts') }}" wire:navigate>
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
                <nav class="border-b border-gray-400 pb-5 px-2">
                    <h3 class="font-bold text-xl">Dennis Finance Blog dashboard</h3>
                </nav>

                <div class="w-[80%] mx-auto bg-red-500">ere

                </div>
            </div>
        </div>
    </div>

</div>
