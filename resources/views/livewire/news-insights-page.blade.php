<div>
    <div class="w-full h-52 relative">
        @if ($this->NewInsights()?->main_image_path)
            <img class="w-full h-full object-cover" src="{{ asset('storage/' . $this->NewInsights()?->main_image_path) }}"
                alt="image path" />
        @else
            <img class="w-full h-full object-cover" src="{{ asset('assets/images/tools1.jpg') }}" alt="default image" />
        @endif
        <div class="absolute left-0 top-0 bg-black opacity-50 w-full h-full"></div>
        <div class="absolute left-1/2 top-1/2 z-10 -translate-x-1/2 -translate-y-1/2">
            <h1 class="text-2xl text-white font-bold italic font-arial">News & Insights</h1>
        </div>
        @can('edit-settings')
            <div class="absolute right-16 top-5 z-30">
                <button class="text-white bg-secondary rounded-md p-2 mx-1" wire:click='updateImageModal'>
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                </button>
            </div>
        @endcan
    </div>

    @if ($NewInsightsMainImageUpdateStatus)
        <div class="fixed inset-0 z-50 flex justify-center items-center bg-black bg-opacity-50">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-5">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Update New Insights Image</h3>
                    <button wire:click='closeUpdateImageModal' class="text-gray-600 hover:text-gray-800">
                        &times;
                    </button>
                </div>
                <div>
                    <div class="flex justify-center mb-4">
                        @if ($createImages)
                            <img class="rounded-lg w-full h-36 object-cover" src="{{ $createImages->temporaryUrl() }}"
                                alt="Preview Image" />
                        @elseif ($this->NewInsights()?->main_image_path)
                            <img class="rounded-lg w-full h-36 object-cover"
                                src="{{ asset('storage/' . $this->NewInsights()?->main_image_path) }}"
                                alt="Current Image" />
                        @else
                            <img class="rounded-lg w-full h-36 object-cover"
                                src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                        @endif
                    </div>
                    <div class="flex justify-center">
                        <input type="file" wire:model="createImages" accept="image/*" id="updateFile" class="hidden">
                        <label for="updateFile" class="cursor-pointer bg-primary text-white px-4 py-2 rounded">
                            Choose Image
                        </label>
                    </div>
                </div>
                <div class="mt-4 flex justify-end">
                    <button wire:click='updateImage' class="bg-primary text-white px-4 py-2 rounded">
                        Save
                    </button>
                </div>
            </div>
        </div>
    @endif

    <div class="w-full bg-white">
        {{-- <section class="mb-7 max-w-6xl mx-auto py-5">
            <h2 class="text-4xl font-semibold mb-6 font-arial uppercase">
                <span class="text-primary">Monthly Finance Newsletter -</span>
                <span class="text-secondary">August 2024</span>
            </h2>
            <div class="bg-primary p-8 rounded-lg shadow-lg">
                <div class="flex flex-row items-center">
                    @if ($newInsights?->title_1_image_path)
                        <img src="{{ asset('storage/' . $newInsights->title_1_image_path) }}"
                            alt="Finance Insights - {{ $newInsights->title_1 ?? 'August 2024' }}"
                            class="w-1/2 rounded-lg mr-8 shadow-lg">
                    @else
                        <img src="{{ asset('assets/images/news1.jpg') }}" alt="Finance Insights - August 2024"
                            class="w-1/2 rounded-lg mr-8 shadow-lg">
                    @endif

                    <div class="text-white font-arial w-1/2">

                        <p class="text-md mb-4">
                            @if ($newInsights && $newInsights->title_1)
                            <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">{{ $newInsights?->title_1 }}</h3>
                            @else
                                <p>
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Inside This Issue:</h3>
                                <ul class="list-disc list-inside mb-6 text-md">
                                    <li>Market Analysis: How inflation is shaping the global economy</li>
                                    <li>Investment Spotlight: Emerging markets to watch in 2024</li>
                                    <li>Expert Opinion: Navigating the volatile cryptocurrency landscape</li>
                                    <li>Feature Article: The future of sustainable finance</li>
                                </ul>
                                <p class="text-md font-semibold text-secondary">
                                    Stay informed and make smarter financial decisions with our expert insights. Don't
                                    miss out on this month's in-depth analysis and practical advice.
                                </p>
                        </p>
                        @endif

                        </p>
                        <p class="text-md mb-4">
                            @if ($newInsights && $newInsights->description_1)
                                <h3 class="text-xl font-semibold mb-2 text-secondary">{{ $newInsights->description_1 }}
                                </h3>
                            @else
                                <p>Welcome to the August 2024 edition of our Monthly Finance Newsletter. This month, we
                                    dive into the latest trends impacting the financial markets and explore new
                                    opportunities for growth and investment.</p>
                            @endif

                        </p>
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal1">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                </div>
            </div>
        </section> --}}

        <!-- Edit Modal -->
        @if ($editModalVisible1)
            <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                    <h2 class="text-xl font-semibold mb-4">Edit Monthly Finance Newsletter</h2>

                    <!-- Edit Form -->
                    <form wire:submit.prevent="updateTitle1Content">

                        <div class="flex justify-center mb-4">
                            @if ($createImages)
                                <img class="rounded-lg w-full h-36 object-cover"
                                    src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                            @elseif ($this->NewInsights()?->title_1_image_path)
                                <img class="rounded-lg w-full h-36 object-cover"
                                    src="{{ asset('storage/' . $this->NewInsights()?->title_1_image_path) }}"
                                    alt="Current Image" />
                            @else
                                <img class="rounded-lg w-full h-36 object-cover"
                                    src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                            @endif
                        </div>
                        <div class="mb-4">
                            <label for="createImages" class="block text-gray-700 font-medium mb-2">Upload New Image
                            </label>
                            <input type="file" id="createImages" wire:model="createImages"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                            @error('createImages')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="title1" class="block text-gray-700 font-medium mb-2">Title</label>
                            <input type="text" id="title1" wire:model="title1"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                            @error('title1')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="des1" class="block text-gray-700 font-medium mb-2">Description</label>
                            <textarea id="des1" wire:model="des1"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary"
                                rows="4"></textarea>
                            @error('des1')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>



                        <div class="flex justify-end space-x-4">
                            <button type="button"
                                class="bg-gray-300 text-gray-700 px-4 py-2 rounded shadow-lg hover:bg-gray-400"
                                wire:click="closeEditModal1">
                                Cancel
                            </button>
                            <button type="submit"
                                class="bg-primary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80">
                                Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
    {{-- mortgage brokers --}}
    <section class="mb-16 max-w-6xl mx-auto">
        <h2 class="text-4xl font-semibold mb-6 mt-10 text-primary font-arial uppercase">Mortgage Brokers</h2>
        <div class="bg-primary p-8 rounded-lg shadow-lg text-white">
            <p class="text-md mb-6 font-arial font-semibold">
            </p>
            <div class="space-y-8">
                <div class="flex items-start">
                    @if ($newInsights?->title_2_image_path)
                        <img src="{{ asset('storage/' . $newInsights->title_2_image_path) }}"
                            alt="Finance Insights - {{ $newInsights->title_2 ?? 'Market Trends' }}"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @else
                        <img src="{{ asset('assets/images/news1.jpg') }}" alt="Market Trends"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @endif
                    <div class="w-2/3 pl-6">
                        <p class="text-md mb-4">
                            @if ($newInsights && $newInsights->title_2)
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">
                                    {{ $newInsights->title_2 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Market Trends</h3>
                            @endif
                        </p>
                        @if ( $newInsights && $newInsights->description_2)
                            <p class="text-base font-arial text-justify">{{ $newInsights->description_2 }}</p>
                        @else
                            <p class="text-base font-arial text-justify">Mortgage brokers are expected to see a steady
                                demand for their services as interest rates
                                fluctuate. A potential increase in first home buyers and refinancing activities may
                                boost
                                their business.</p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal2">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                </div>

                @if ($editModalVisible2)
                    <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                        <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                            <h2 class="text-xl font-semibold mb-4">Mortgage Brokers</h2>

                            <!-- Edit Form -->
                            <form wire:submit.prevent="updateTitle2Content">

                                <div class="flex justify-center mb-4">
                                    @if ($createImages)
                                        <img class="rounded-lg w-full h-36 object-cover"
                                            src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                    @elseif ($this->NewInsights()?->title_2_image_path)
                                        <img class="rounded-lg w-full h-36 object-cover"
                                            src="{{ asset('storage/' . $this->NewInsights()?->title_2_image_path) }}"
                                            alt="Current Image" />
                                    @else
                                        <img class="rounded-lg w-full h-36 object-cover"
                                            src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                                    @endif
                                </div>
                                <div class="mb-4">
                                    <label for="createImages" class="block text-gray-700 font-medium mb-2">Upload New
                                        Image
                                    </label>
                                    <input type="file" id="createImages" wire:model="createImages"
                                        class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                                    @error('createImages')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="title2" class="block text-gray-700 font-medium mb-2">Title</label>
                                    <input type="text" id="title2" wire:model="title2"
                                        class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black">
                                    @error('title2')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="des2"
                                        class="block text-gray-700 font-medium mb-2">Description</label>
                                    <textarea id="des2" wire:model="des2"
                                        class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black"
                                        rows="4"></textarea>
                                    @error('des2')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="flex justify-end space-x-4">
                                    <button type="button"
                                        class="bg-gray-300 text-gray-700 px-4 py-2 rounded shadow-lg hover:bg-gray-400"
                                        wire:click="closeEditModal2">
                                        Cancel
                                    </button>
                                    <button type="submit"
                                        class="bg-primary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80">
                                        Save
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
                <div class="flex items-start">
                    @if ($newInsights?->title_3_image_path)
                        <img src="{{ asset('storage/' . $newInsights->title_3_image_path) }}"
                            alt="Finance Insights - {{ $newInsights->title_3 ?? 'August 2024' }}"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @else
                        <img src="{{ asset('assets/images/regular1.jpg') }}" alt="Finance Insights - August 2024"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @endif
                    <div class="w-2/3 pl-6">
                        <p class="text-md mb-4">
                            @if ( $newInsights && $newInsights->title_3)
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">
                                    {{ $newInsights->title_3 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Regulatory Changes</h3>
                            @endif
                        </p>
                        @if ( $newInsights && $newInsights->description_3)
                            <p class="text-base font-arial text-justify">{{ $newInsights->description_3 }}</p>
                        @else
                            <p class="text-base font-arial text-justify">Continued regulatory scrutiny may require brokers to adapt their practices, emphasizing
                                compliance and transparency.
                                Technology Integration: Increased use of digital platforms and tools will streamline the
                                mortgage application process, enhancing customer experience.</p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal3">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                </div>

                @if ($editModalVisible3)
                    <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                        <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                            <h2 class="text-xl font-semibold mb-4">Mortgage Brokers</h2>

                            <!-- Edit Form -->
                            <form wire:submit.prevent="updateTitle3Content">

                                <div class="flex justify-center mb-4">
                                    @if ($createImages)
                                        <img class="rounded-lg w-full h-36 object-cover"
                                            src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                    @elseif ($this->NewInsights()?->title_3_image_path)
                                        <img class="rounded-lg w-full h-36 object-cover"
                                            src="{{ asset('storage/' . $this->NewInsights()?->title_3_image_path) }}"
                                            alt="Current Image" />
                                    @else
                                        <img class="rounded-lg w-full h-36 object-cover"
                                            src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                                    @endif
                                </div>
                                <div class="mb-4">
                                    <label for="createImages" class="block text-gray-700 font-medium mb-2">Upload New
                                        Image
                                    </label>
                                    <input type="file" id="createImages" wire:model="createImages"
                                        class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                                    @error('createImages')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="title3" class="block text-gray-700 font-medium mb-2">Title</label>
                                    <input type="text" id="title3" wire:model="title3"
                                        class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black">
                                    @error('title3')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="des3"
                                        class="block text-gray-700 font-medium mb-2">Description</label>
                                    <textarea id="des3" wire:model="des3"
                                        class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black"
                                        rows="4"></textarea>
                                    @error('des3')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="flex justify-end space-x-4">
                                    <button type="button"
                                        class="bg-gray-300 text-gray-700 px-4 py-2 rounded shadow-lg hover:bg-gray-400"
                                        wire:click="closeEditModal3">
                                        Cancel
                                    </button>
                                    <button type="submit"
                                        class="bg-primary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80">
                                        Save
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif


            </div>
        </div>
    </section>





    {{-- First Home Owners --}}
    <section class="mb-16 max-w-6xl mx-auto">
        <h2 class="text-4xl font-semibold mb-6 text-primary font-arial uppercase">First Home Owners</h2>
        <div class="bg-primary p-8 rounded-lg shadow-lg text-white">
            <p class="text-md mb-6 font-arial font-semibold">
            </p>
            <div class="space-y-8">
                <div class="flex items-start">
                    @if ($newInsights?->title_4_image_path)
                        <img src="{{ asset('storage/' . $newInsights->title_4_image_path) }}"
                            alt="Finance Insights - {{ $newInsights->title_4 ?? 'Affordability Challenges' }}"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @else
                        <img src="{{ asset('assets/images/a1.jpg') }}" alt="Affordability Challenges"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @endif
                    <div class="w-2/3 pl-6">
                        <p class="text-md mb-4">
                            @if ($newInsights && $newInsights->title_4)
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">
                                    {{ $newInsights->title_4 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Affordability Challenges</h3>
                            @endif
                        </p>
                        @if ( $newInsights && $newInsights->description_4)
                            <p class="text-base font-arial text-justify">{{ $newInsights->description_4 }}</p>
                        @else
                            <p class="text-base font-arial text-justify">First home buyers may face ongoing challenges due to rising property prices and interest
                                rates, potentially leading to decreased affordability.</p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal4">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                </div>

                @if ($editModalVisible4)
                    <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                        <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                            <h2 class="text-xl font-semibold mb-4"></h2>

                            <!-- Edit Form -->
                            <form wire:submit.prevent="updateTitle4Content">

                                <div class="flex justify-center mb-4">
                                    @if ($createImages)
                                        <img class="rounded-lg w-full h-36 object-cover"
                                            src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                    @elseif ($this->NewInsights()?->title_4_image_path)
                                        <img class="rounded-lg w-full h-36 object-cover"
                                            src="{{ asset('storage/' . $this->NewInsights()?->title_4_image_path) }}"
                                            alt="Current Image" />
                                    @else
                                        <img class="rounded-lg w-full h-36 object-cover"
                                            src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                                    @endif
                                </div>
                                <div class="mb-4">
                                    <label for="createImages" class="block text-gray-700 font-medium mb-2">Upload New
                                        Image
                                    </label>
                                    <input type="file" id="createImages" wire:model="createImages"
                                        class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                                    @error('createImages')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="title4" class="block text-gray-700 font-medium mb-2">Title</label>
                                    <input type="text" id="title4" wire:model="title4"
                                        class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black">
                                    @error('title4')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="des4"
                                        class="block text-gray-700 font-medium mb-2">Description</label>
                                    <textarea id="des4" wire:model="des4"
                                        class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black"
                                        rows="4"></textarea>
                                    @error('des4')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="flex justify-end space-x-4">
                                    <button type="button"
                                        class="bg-gray-300 text-gray-700 px-4 py-2 rounded shadow-lg hover:bg-gray-400"
                                        wire:click="closeEditModal4">
                                        Cancel
                                    </button>
                                    <button type="submit"
                                        class="bg-primary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80">
                                        Save
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
                <div class="flex items-start">
                    @if ($newInsights?->title_5_image_path)
                        <img src="{{ asset('storage/' . $newInsights->title_5_image_path) }}"
                            alt="Finance Insights - {{ $newInsights->title_5 ?? 'Government Incentives' }}"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @else
                        <img src="{{ asset('assets/images/g3.jpg') }}" alt="Government Incentives"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @endif
                    <div class="w-2/3 pl-6">
                        <p class="text-md mb-4">
                            @if ( $newInsights && $newInsights->title_5)
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">
                                    {{ $newInsights->title_5 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Government Incentives</h3>
                            @endif
                        </p>
                        @if ( $newInsights && $newInsights->description_5)
                            <p class="text-base font-arial text-justify">{{ $newInsights->description_5 }}</p>
                        @else
                            <p class="text-base font-arial text-justify">Initiatives like grants or concessions may encourage first-time buyers, but their effectiveness will depend on market conditions.</p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal5">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                </div>

                @if ($editModalVisible5)
                <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                        <h2 class="text-xl font-semibold mb-4"></h2>

                        <!-- Edit Form -->
                        <form wire:submit.prevent="updateTitle5Content">

                            <div class="flex justify-center mb-4">
                                @if ($createImages)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                @elseif ($this->NewInsights()?->title_5_image_path)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('storage/' . $this->NewInsights()?->title_5_image_path) }}"
                                        alt="Current Image" />
                                @else
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                                @endif
                            </div>
                            <div class="mb-4">
                                <label for="createImages" class="block text-gray-700 font-medium mb-2">Upload New
                                    Image
                                </label>
                                <input type="file" id="createImages" wire:model="createImages"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                                @error('createImages')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="title5" class="block text-gray-700 font-medium mb-2">Title</label>
                                <input type="text" id="title5" wire:model="title5"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black">
                                @error('title5')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="des5"
                                    class="block text-gray-700 font-medium mb-2">Description</label>
                                <textarea id="des5" wire:model="des5"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black"
                                    rows="4"></textarea>
                                @error('des5')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex justify-end space-x-4">
                                <button type="button"
                                    class="bg-gray-300 text-gray-700 px-4 py-2 rounded shadow-lg hover:bg-gray-400"
                                    wire:click="closeEditModal5">
                                    Cancel
                                </button>
                                <button type="submit"
                                    class="bg-primary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

                <div class="flex items-start">
                    @if ($newInsights?->title_6_image_path)
                        <img src="{{ asset('storage/' . $newInsights->title_6_image_path) }}"
                            alt="Finance Insights - {{ $newInsights->title_6 ?? 'Market Entry' }}"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @else
                        <img src="{{ asset('assets/images/me2.jpg') }}" alt="Market Entry"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @endif
                    <div class="w-2/3 pl-6">
                        <p class="text-md mb-4">
                            @if ( $newInsights && $newInsights->title_6)
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">
                                    {{ $newInsights->title_6 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Market Entry</h3>
                            @endif
                        </p>
                        @if ( $newInsights && $newInsights->description_6)
                            <p class="text-base font-arial text-justify">{{ $newInsights->description_6 }}</p>
                        @else
                            <p class="text-base font-arial text-justify">A shift towards more affordable housing options or regional areas may attract first home
                                buyers looking for better value.</p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal6">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                </div>

                @if ($editModalVisible6)
                <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                        <h2 class="text-xl font-semibold mb-4"></h2>

                        <!-- Edit Form -->
                        <form wire:submit.prevent="updateTitle6Content">

                            <div class="flex justify-center mb-4">
                                @if ($createImages)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                @elseif ($this->NewInsights()?->title_6_image_path)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('storage/' . $this->NewInsights()?->title_6_image_path) }}"
                                        alt="Current Image" />
                                @else
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                                @endif
                            </div>
                            <div class="mb-4">
                                <label for="createImages" class="block text-gray-700 font-medium mb-2">Upload New
                                    Image
                                </label>
                                <input type="file" id="createImages" wire:model="createImages"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                                @error('createImages')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="title6" class="block text-gray-700 font-medium mb-2">Title</label>
                                <input type="text" id="title6" wire:model="title6"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black">
                                @error('title6')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="des6"
                                    class="block text-gray-700 font-medium mb-2">Description</label>
                                <textarea id="des6" wire:model="des6"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black"
                                    rows="4"></textarea>
                                @error('des6')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex justify-end space-x-4">
                                <button type="button"
                                    class="bg-gray-300 text-gray-700 px-4 py-2 rounded shadow-lg hover:bg-gray-400"
                                    wire:click="closeEditModal6">
                                    Cancel
                                </button>
                                <button type="submit"
                                    class="bg-primary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif



            </div>
        </div>
    </section>

    {{-- Existing Home Owners --}}
    <section class="mb-16 max-w-6xl mx-auto">
        <h2 class="text-4xl font-semibold mb-6 text-primary font-arial uppercase">Existing Home Owners</h2>
        <div class="bg-primary p-8 rounded-lg shadow-lg text-white">
            <p class="text-md mb-6 font-arial font-semibold">
            </p>
            <div class="space-y-8">
                <div class="flex items-start">
                    @if (  $newInsights?->title_7_image_path)
                        <img src="{{ asset('storage/' . $newInsights->title_7_image_path) }}"
                            alt="Finance Insights - {{ $newInsights->title_7 ?? 'Refinancing Trends' }}"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @else
                        <img src="{{ asset('assets/images/me2.jpg') }}" alt="Refinancing Trends"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @endif
                    <div class="w-2/3 pl-6">
                        <p class="text-md mb-4">
                            @if ( $newInsights && $newInsights->title_7)
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">
                                    {{ $newInsights->title_7 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Refinancing Trends</h3>
                            @endif
                        </p>
                        @if ( $newInsights && $newInsights->description_7)
                            <p class="text-base font-arial text-justify">{{ $newInsights->description_7 }}</p>
                        @else
                            <p class="text-base font-arial text-justify"> Many existing homeowners may consider refinancing to secure lower interest rates, particularly if rates decrease.</p>
                            <p class="text-base font-arial text-justify">Home Equity Utilization: Homeowners may leverage their home equity for renovations or investments, but economic uncertainty could impact their willingness to do so.</p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal7">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                </div>

                @if ($editModalVisible7)
                <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                        <h2 class="text-xl font-semibold mb-4"></h2>

                        <!-- Edit Form -->
                        <form wire:submit.prevent="updateTitle7Content">

                            <div class="flex justify-center mb-4">
                                @if ($createImages)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                @elseif ($this->NewInsights()?->title_7_image_path)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('storage/' . $this->NewInsights()?->title_7_image_path) }}"
                                        alt="Current Image" />
                                @else
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                                @endif
                            </div>
                            <div class="mb-4">
                                <label for="createImages" class="block text-gray-700 font-medium mb-2">Upload New
                                    Image
                                </label>
                                <input type="file" id="createImages" wire:model="createImages"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                                @error('createImages')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="title7" class="block text-gray-700 font-medium mb-2">Title</label>
                                <input type="text" id="title7" wire:model="title7"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black">
                                @error('title7')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="des7"
                                    class="block text-gray-700 font-medium mb-2">Description</label>
                                <textarea id="des7" wire:model="des7"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black"
                                    rows="4"></textarea>
                                @error('des7')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex justify-end space-x-4">
                                <button type="button"
                                    class="bg-gray-300 text-gray-700 px-4 py-2 rounded shadow-lg hover:bg-gray-400"
                                    wire:click="closeEditModal7">
                                    Cancel
                                </button>
                                <button type="submit"
                                    class="bg-primary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
              

                <div class="flex items-start">
                    @if ($newInsights?->title_8_image_path)
                        <img src="{{ asset('storage/' . $newInsights->title_8_image_path) }}"
                            alt="Finance Insights - {{ $newInsights->title_8 ?? 'Market Stability' }}"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @else
                        <img src="{{ asset('assets/images/ms1.jpg') }}" alt="Market Stability"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @endif
                    <div class="w-2/3 pl-6">
                        <p class="text-md mb-4">
                            @if ( $newInsights && $newInsights->title_8)
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">
                                    {{ $newInsights->title_8 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Market Stability</h3>
                            @endif
                        </p>
                        @if ( $newInsights && $newInsights->description_8)
                            <p class="text-base font-arial text-justify">{{ $newInsights->description_8 }}</p>
                        @else
                            <p class="text-base font-arial text-justify"> Existing homeowners may benefit from a stable housing market, maintaining property values
                                and encouraging investment in home improvements.</p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal8">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                </div>

                @if ($editModalVisible8)
                <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                        <h2 class="text-xl font-semibold mb-4"></h2>

                        <!-- Edit Form -->
                        <form wire:submit.prevent="updateTitle8Content">

                            <div class="flex justify-center mb-4">
                                @if ($createImages)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                @elseif ($this->NewInsights()?->title_8_image_path)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('storage/' . $this->NewInsights()?->title_8_image_path) }}"
                                        alt="Current Image" />
                                @else
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                                @endif
                            </div>
                            <div class="mb-4">
                                <label for="createImages" class="block text-gray-700 font-medium mb-2">Upload New
                                    Image
                                </label>
                                <input type="file" id="createImages" wire:model="createImages"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                                @error('createImages')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="title8" class="block text-gray-700 font-medium mb-2">Title</label>
                                <input type="text" id="title8" wire:model="title8"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black">
                                @error('title8')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="des8"
                                    class="block text-gray-700 font-medium mb-2">Description</label>
                                <textarea id="des8" wire:model="des8"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black"
                                    rows="4"></textarea>
                                @error('des8')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex justify-end space-x-4">
                                <button type="button"
                                    class="bg-gray-300 text-gray-700 px-4 py-2 rounded shadow-lg hover:bg-gray-400"
                                    wire:click="closeEditModal8">
                                    Cancel
                                </button>
                                <button type="submit"
                                    class="bg-primary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif




            </div>
        </div>
    </section>
    {{-- Investors Not Involved in Home Ownership --}}
    <section class="mb-16 max-w-6xl mx-auto">
        <h2 class="text-4xl font-semibold mb-6 text-primary font-arial uppercase">Investors Not Involved in Home
            Ownership</h2>
        <div class="bg-primary p-8 rounded-lg shadow-lg text-white">
            <p class="text-md mb-6 font-arial font-semibold">
            </p>
            <div class="space-y-8">
                <div class="flex items-start">
                    @if ($newInsights?->title_9_image_path)
                        <img src="{{ asset('storage/' . $newInsights->title_9_image_path) }}"
                            alt="Finance Insights - {{ $newInsights->title_9 ?? 'Rental Market Dynamics' }}"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @else
                        <img src="{{ asset('assets/images/rm1.jpg') }}" alt="Rental Market Dynamics"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @endif
                    <div class="w-2/3 pl-6">
                        <p class="text-md mb-4">
                            @if ( $newInsights && $newInsights->title_9)
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">
                                    {{ $newInsights->title_9 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Rental Market Dynamics</h3>
                            @endif
                        </p>
                        @if ($newInsights && $newInsights->description_9)
                            <p class="text-base font-arial text-justify">{{ $newInsights->description_9 }}</p>
                        @else
                            <p class="text-base font-arial text-justify">Investors focusing on rental properties may see opportunities in areas with high rental
                                demand, especially as home ownership becomes less attainable for many.</p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal9">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                </div>

                @if ($editModalVisible9)
                <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                        <h2 class="text-xl font-semibold mb-4"></h2>

                        <!-- Edit Form -->
                        <form wire:submit.prevent="updateTitle9Content">

                            <div class="flex justify-center mb-4">
                                @if ($createImages)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                @elseif ($this->NewInsights()?->title_9_image_path)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('storage/' . $this->NewInsights()?->title_9_image_path) }}"
                                        alt="Current Image" />
                                @else
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                                @endif
                            </div>
                            <div class="mb-4">
                                <label for="createImages" class="block text-gray-700 font-medium mb-2">Upload New
                                    Image
                                </label>
                                <input type="file" id="createImages" wire:model="createImages"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                                @error('createImages')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="title9" class="block text-gray-700 font-medium mb-2">Title</label>
                                <input type="text" id="title9" wire:model="title9"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black">
                                @error('title9')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="des9"
                                    class="block text-gray-700 font-medium mb-2">Description</label>
                                <textarea id="des9" wire:model="des9"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black"
                                    rows="4"></textarea>
                                @error('des9')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex justify-end space-x-4">
                                <button type="button"
                                    class="bg-gray-300 text-gray-700 px-4 py-2 rounded shadow-lg hover:bg-gray-400"
                                    wire:click="closeEditModal9">
                                    Cancel
                                </button>
                                <button type="submit"
                                    class="bg-primary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
                <div class="flex items-start">
                    @if ($newInsights?->title_10_image_path)
                        <img src="{{ asset('storage/' . $newInsights->title_10_image_path) }}"
                            alt="Finance Insights - {{ $newInsights->title_10 ?? 'Diversification Strategies' }}"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @else
                        <img src="{{ asset('assets/images/d4.jpg') }}" alt="Diversification Strategies"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @endif
                    <div class="w-2/3 pl-6">
                        <p class="text-md mb-4">
                            @if ( $newInsights && $newInsights->title_10)
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">
                                    {{ $newInsights->title_10 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Diversification Strategies</h3>
                            @endif
                        </p>
                        @if ( $newInsights && $newInsights->description_10)
                            <p class="text-base font-arial text-justify">{{ $newInsights->description_10 }}</p>
                        @else
                            <p class="text-base font-arial text-justify">Investors may diversify their portfolios, exploring alternatives like commercial real estate
                                or real estate investment trusts (REITs) to mitigate risks associated with residential
                                markets.</p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal10">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                </div>

                @if ($editModalVisible10)
                <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                        <h2 class="text-xl font-semibold mb-4"></h2>

                        <!-- Edit Form -->
                        <form wire:submit.prevent="updateTitle10Content">

                            <div class="flex justify-center mb-4">
                                @if ($createImages)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                @elseif ($this->NewInsights()?->title_10_image_path)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('storage/' . $this->NewInsights()?->title_10_image_path) }}"
                                        alt="Current Image" />
                                @else
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                                @endif
                            </div>
                            <div class="mb-4">
                                <label for="createImages" class="block text-gray-700 font-medium mb-2">Upload New
                                    Image
                                </label>
                                <input type="file" id="createImages" wire:model="createImages"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                                @error('createImages')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="title10" class="block text-gray-700 font-medium mb-2">Title</label>
                                <input type="text" id="title10" wire:model="title10"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black">
                                @error('title10')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="des10"
                                    class="block text-gray-700 font-medium mb-2">Description</label>
                                <textarea id="des10" wire:model="des10"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black"
                                    rows="4"></textarea>
                                @error('des10')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex justify-end space-x-4">
                                <button type="button"
                                    class="bg-gray-300 text-gray-700 px-4 py-2 rounded shadow-lg hover:bg-gray-400"
                                    wire:click="closeEditModal10">
                                    Cancel
                                </button>
                                <button type="submit"
                                    class="bg-primary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
                <div class="flex items-start">
                    @if ($newInsights?->title_11_image_path)
                        <img src="{{ asset('storage/' . $newInsights->title_11_image_path) }}"
                            alt="Finance Insights - {{ $newInsights->title_11 ?? 'Economic Influences' }}"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @else
                        <img src="{{ asset('assets/images/e2.jpg') }}" alt="Economic Influences"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @endif
                    <div class="w-2/3 pl-6">
                        <p class="text-md mb-4">
                            @if ($newInsights && $newInsights->title_11)
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">
                                    {{ $newInsights->title_11 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Economic Influences</h3>
                            @endif
                        </p>
                        @if ( $newInsights && $newInsights->description_11)
                            <p class="text-base font-arial text-justify">{{ $newInsights->description_11 }}</p>
                        @else
                            <p class="text-base font-arial text-justify">Economic conditions, including employment rates and inflation, will significantly impact investor confidence and strategies.</p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal11">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                </div>

                @if ($editModalVisible11)
                <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                        <h2 class="text-xl font-semibold mb-4"></h2>

                        <!-- Edit Form -->
                        <form wire:submit.prevent="updateTitle11Content">

                            <div class="flex justify-center mb-4">
                                @if ($createImages)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                @elseif ($this->NewInsights()?->title_11_image_path)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('storage/' . $this->NewInsights()?->title_11_image_path) }}"
                                        alt="Current Image" />
                                @else
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                                @endif
                            </div>
                            <div class="mb-4">
                                <label for="createImages" class="block text-gray-700 font-medium mb-2">Upload New
                                    Image
                                </label>
                                <input type="file" id="createImages" wire:model="createImages"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                                @error('createImages')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="title11" class="block text-gray-700 font-medium mb-2">Title</label>
                                <input type="text" id="title11" wire:model="title11"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black">
                                @error('title11')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="des11"
                                    class="block text-gray-700 font-medium mb-2">Description</label>
                                <textarea id="des11" wire:model="des11"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black"
                                    rows="4"></textarea>
                                @error('des11')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex justify-end space-x-4">
                                <button type="button"
                                    class="bg-gray-300 text-gray-700 px-4 py-2 rounded shadow-lg hover:bg-gray-400"
                                    wire:click="closeEditModal11">
                                    Cancel
                                </button>
                                <button type="submit"
                                    class="bg-primary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif


            </div>
        </div>
    </section>
    {{-- Overall Outlook --}}
    <section class="mb-16 max-w-6xl mx-auto">
        <h2 class="text-4xl font-semibold mb-6 text-primary font-arial uppercase">Overall Outlook</h2>
        <div class="bg-primary p-8 rounded-lg shadow-lg text-white">
            <p class="text-md mb-6 font-arial font-semibold">
            </p>
            <div class="space-y-8">
                <div class="flex items-start">
                    @if ($newInsights?->title_12_image_path)
                        <img src="{{ asset('storage/' . $newInsights->title_12_image_path) }}"
                            alt="Finance Insights - {{ $newInsights->title_12 ?? 'Market Volatility' }}"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @else
                        <img src="{{ asset('assets/images/mv4.jpg') }}" alt="Market Volatility"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @endif
                    <div class="w-2/3 pl-6">
                        <p class="text-md mb-4">
                            @if ($newInsights && $newInsights->title_12)
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">
                                    {{ $newInsights->title_12 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Market Volatility</h3>
                            @endif
                        </p>
                        @if ($newInsights && $newInsights->description_12)
                            <p class="text-base font-arial text-justify">{{ $newInsights->description_12 }}</p>
                        @else
                            <p class="text-base font-arial text-justify">The housing market may experience volatility due to economic factors, interest rates, and
                                government policies, influencing all stakeholders.</p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal12">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                </div>

                @if ($editModalVisible12)
                <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                        <h2 class="text-xl font-semibold mb-4"></h2>

                        <!-- Edit Form -->
                        <form wire:submit.prevent="updateTitle12Content">

                            <div class="flex justify-center mb-4">
                                @if ($createImages)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                @elseif ($this->NewInsights()?->title_12_image_path)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('storage/' . $this->NewInsights()?->title_12_image_path) }}"
                                        alt="Current Image" />
                                @else
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                                @endif
                            </div>
                            <div class="mb-4">
                                <label for="createImages" class="block text-gray-700 font-medium mb-2">Upload New
                                    Image
                                </label>
                                <input type="file" id="createImages" wire:model="createImages"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                                @error('createImages')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="title12" class="block text-gray-700 font-medium mb-2">Title</label>
                                <input type="text" id="title12" wire:model="title12"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black">
                                @error('title12')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="des12"
                                    class="block text-gray-700 font-medium mb-2">Description</label>
                                <textarea id="des12" wire:model="des12"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black"
                                    rows="4"></textarea>
                                @error('des12')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex justify-end space-x-4">
                                <button type="button"
                                    class="bg-gray-300 text-gray-700 px-4 py-2 rounded shadow-lg hover:bg-gray-400"
                                    wire:click="closeEditModal12">
                                    Cancel
                                </button>
                                <button type="submit"
                                    class="bg-primary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

                <div class="flex items-start">
                    @if ($newInsights?->title_13_image_path)
                        <img src="{{ asset('storage/' . $newInsights->title_13_image_path) }}"
                            alt="Finance Insights - {{ $newInsights->title_13 ?? 'Long-term Trends' }}"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @else
                        <img src="{{ asset('assets/images/L3.jpg') }}" alt="Long-term Trends"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @endif
                    <div class="w-2/3 pl-6">
                        <p class="text-md mb-4">
                            @if ($newInsights && $newInsights->title_13)
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">
                                    {{ $newInsights->title_13 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Long-term Trends</h3>
                            @endif
                        </p>
                        @if ( $newInsights && $newInsights->description_13)
                            <p class="text-base font-arial text-justify">{{ $newInsights->description_13 }}</p>
                        @else
                            <p class="text-base font-arial text-justify">Sustainable growth in the housing market will depend on addressing affordability, increasing
                                supply, and ensuring access to finance for all segments.</p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal13">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                </div>

                @if ($editModalVisible13)
                <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                        <h2 class="text-xl font-semibold mb-4"></h2>

                        <!-- Edit Form -->
                        <form wire:submit.prevent="updateTitle13Content">

                            <div class="flex justify-center mb-4">
                                @if ($createImages)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                @elseif ($this->NewInsights()?->title_13_image_path)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('storage/' . $this->NewInsights()?->title_13_image_path) }}"
                                        alt="Current Image" />
                                @else
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                                @endif
                            </div>
                            <div class="mb-4">
                                <label for="createImages" class="block text-gray-700 font-medium mb-2">Upload New
                                    Image
                                </label>
                                <input type="file" id="createImages" wire:model="createImages"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                                @error('createImages')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="title13" class="block text-gray-700 font-medium mb-2">Title</label>
                                <input type="text" id="title13" wire:model="title13"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black">
                                @error('title13')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="des13"
                                    class="block text-gray-700 font-medium mb-2">Description</label>
                                <textarea id="des13" wire:model="des13"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black"
                                    rows="4"></textarea>
                                @error('des13')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex justify-end space-x-4">
                                <button type="button"
                                    class="bg-gray-300 text-gray-700 px-4 py-2 rounded shadow-lg hover:bg-gray-400"
                                    wire:click="closeEditModal13">
                                    Cancel
                                </button>
                                <button type="submit"
                                    class="bg-primary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif



            </div>
        </div>
    </section>

    <!-- Recent Activity Section -->
    <section class="mb-16 max-w-6xl mx-auto">
        <h2 class="text-4xl font-semibold mb-6 text-primary font-arial uppercase">Recent Activity</h2>
        <div class="bg-primary p-8 rounded-lg shadow-lg text-white">
            <p class="text-md mb-6 font-arial font-semibold">
                Explore our latest events and activities. Here's what we've been up to recently:
            </p>
            <!-- Example Activities -->
            <div class="space-y-8">
                <!-- Activity 1 -->
                <div class="flex items-start">
                    @if ($newInsights?->title_14_image_path)
                        <img src="{{ asset('storage/' . $newInsights->title_14_image_path) }}"
                            alt="Finance Insights - {{ $newInsights->title_14 ?? 'Event 1' }}"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @else
                        <img src="{{ asset('assets/images/activity1.jpg') }}" alt="Annual Finance Summit 2024"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @endif
                    <div class="w-2/3 pl-6">
                        <p class="text-md mb-4">
                            @if ( $newInsights && $newInsights->title_14)
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">
                                    {{ $newInsights->title_14 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Annual Finance Summit </h3>
                            @endif
                        </p>
                        @if ($newInsights && $newInsights->description_14)
                            <p class="text-base font-arial text-justify">{{ $newInsights->description_14 }}</p>
                        @else
                            <p class="text-base font-arial text-justify">Our team participated in the Annual Finance Summit , where industry leaders discussed
                                the future of global markets and investment strategies. It was an insightful event with key
                                takeaways for all attendees.</p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal14">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                </div>

                @if ($editModalVisible14)
                <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                        <h2 class="text-xl font-semibold mb-4"></h2>

                        <!-- Edit Form -->
                        <form wire:submit.prevent="updateTitle14Content">

                            <div class="flex justify-center mb-4">
                                @if ($createImages)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                @elseif ($this->NewInsights()?->title_14_image_path)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('storage/' . $this->NewInsights()?->title_14_image_path) }}"
                                        alt="Current Image" />
                                @else
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                                @endif
                            </div>
                            <div class="mb-4">
                                <label for="createImages" class="block text-gray-700 font-medium mb-2">Upload New
                                    Image
                                </label>
                                <input type="file" id="createImages" wire:model="createImages"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                                @error('createImages')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="title14" class="block text-gray-700 font-medium mb-2">Title</label>
                                <input type="text" id="title14" wire:model="title14"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black">
                                @error('title14')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="des14"
                                    class="block text-gray-700 font-medium mb-2">Description</label>
                                <textarea id="des14" wire:model="des14"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black"
                                    rows="4"></textarea>
                                @error('des14')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex justify-end space-x-4">
                                <button type="button"
                                    class="bg-gray-300 text-gray-700 px-4 py-2 rounded shadow-lg hover:bg-gray-400"
                                    wire:click="closeEditModal14">
                                    Cancel
                                </button>
                                <button type="submit"
                                    class="bg-primary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
                <!-- Activity 2 -->
                <div class="flex items-start">
                    @if ($newInsights?->title_15_image_path)
                        <img src="{{ asset('storage/' . $newInsights->title_15_image_path) }}"
                            alt="Finance Insights - {{ $newInsights->title_15 ?? 'Event 2' }}"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @else
                        <img src="{{ asset('assets/images/activity2.jpg') }}" alt="Quarterly Team Building Retreat"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @endif
                    <div class="w-2/3 pl-6">
                        <p class="text-md mb-4">
                            @if ($newInsights && $newInsights->title_15)
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">
                                    {{ $newInsights->title_15 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Quarterly Team Building Retreat</h3>
                            @endif
                        </p>
                        @if ( $newInsights && $newInsights->description_15)
                            <p class="text-base font-arial text-justify">{{ $newInsights->description_15 }}</p>
                        @else
                            <p class="text-base font-arial text-justify">Our recent team-building retreat brought together members from across the company to
                                collaborate and strategize for the upcoming quarter. The retreat was filled with productive
                                sessions and fun activities.</p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal15">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                </div>

                @if ($editModalVisible15)
                <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                        <h2 class="text-xl font-semibold mb-4"></h2>

                        <!-- Edit Form -->
                        <form wire:submit.prevent="updateTitle15Content">

                            <div class="flex justify-center mb-4">
                                @if ($createImages)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                @elseif ($this->NewInsights()?->title_15_image_path)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('storage/' . $this->NewInsights()?->title_15_image_path) }}"
                                        alt="Current Image" />
                                @else
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                                @endif
                            </div>
                            <div class="mb-4">
                                <label for="createImages" class="block text-gray-700 font-medium mb-2">Upload New
                                    Image
                                </label>
                                <input type="file" id="createImages" wire:model="createImages"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                                @error('createImages')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="title15" class="block text-gray-700 font-medium mb-2">Title</label>
                                <input type="text" id="title15" wire:model="title15"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black">
                                @error('title15')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="des15"
                                    class="block text-gray-700 font-medium mb-2">Description</label>
                                <textarea id="des15" wire:model="des15"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black"
                                    rows="4"></textarea>
                                @error('des15')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex justify-end space-x-4">
                                <button type="button"
                                    class="bg-gray-300 text-gray-700 px-4 py-2 rounded shadow-lg hover:bg-gray-400"
                                    wire:click="closeEditModal15">
                                    Cancel
                                </button>
                                <button type="submit"
                                    class="bg-primary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif


                <!-- Activity 3 -->
                <div class="flex items-start">
                    @if ($newInsights?->title_16_image_path)
                        <img src="{{ asset('storage/' . $newInsights->title_16_image_path) }}"
                            alt="Finance Insights - {{ $newInsights->title_16 ?? 'Event 3' }}"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @else
                        <img src="{{ asset('assets/images/activity3.jpg') }}" alt="Charity Fundraising Event"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @endif
                    <div class="w-2/3 pl-6">
                        <p class="text-md mb-4">
                            @if ($newInsights && $newInsights->title_16)
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">
                                    {{ $newInsights->title_16 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Charity Fundraising Event</h3>
                            @endif
                        </p>
                        @if ($newInsights && $newInsights->description_16)
                            <p class="text-base font-arial text-justify">{{ $newInsights->description_16 }}</p>
                        @else
                            <p class="text-base font-arial text-justify">We recently hosted a charity fundraising event in support of local communities. The event
                                was a great success, raising significant funds for various charitable causes and
                                strengthening our commitment to social responsibility.</p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal16">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                </div>

                @if ($editModalVisible16)
                <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                        <h2 class="text-xl font-semibold mb-4"></h2>

                        <!-- Edit Form -->
                        <form wire:submit.prevent="updateTitle16Content">

                            <div class="flex justify-center mb-4">
                                @if ($createImages)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                @elseif ($this->NewInsights()?->title_16_image_path)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('storage/' . $this->NewInsights()?->title_16_image_path) }}"
                                        alt="Current Image" />
                                @else
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                                @endif
                            </div>
                            <div class="mb-4">
                                <label for="createImages" class="block text-gray-700 font-medium mb-2">Upload New
                                    Image
                                </label>
                                <input type="file" id="createImages" wire:model="createImages"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                                @error('createImages')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="title16" class="block text-gray-700 font-medium mb-2">Title</label>
                                <input type="text" id="title16" wire:model="title16"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black">
                                @error('title16')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="des16"
                                    class="block text-gray-700 font-medium mb-2">Description</label>
                                <textarea id="des16" wire:model="des16"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black"
                                    rows="4"></textarea>
                                @error('des16')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex justify-end space-x-4">
                                <button type="button"
                                    class="bg-gray-300 text-gray-700 px-4 py-2 rounded shadow-lg hover:bg-gray-400"
                                    wire:click="closeEditModal16">
                                    Cancel
                                </button>
                                <button type="submit"
                                    class="bg-primary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

                {{-- <div class="flex items-start">
                    <img src="{{ asset('assets/images/banking1.jpg') }}" alt="Event 3"
                        class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    <div class="w-2/3 pl-6">
                        <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Banking Services</h3>
                        <p class="text-base font-arial text-justify">
                            Checking and savings accounts Certificates of deposit (CDs) Personal loans and lines of
                            credit Mortgage lending and refinancing
                        </p>
                    </div>
                </div> --}}

                <div class="flex items-start">
                    @if ($newInsights?->title_17_image_path)
                        <img src="{{ asset('storage/' . $newInsights->title_17_image_path) }}"
                            alt="Finance Insights - {{ $newInsights->title_17 ?? 'Event 4' }}"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @else
                        <img src="{{ asset('assets/images/banking1.jpg') }}" alt="Banking Services"
                            class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                    @endif
                    <div class="w-2/3 pl-6">
                        <p class="text-md mb-4">
                            @if ($newInsights && $newInsights->title_17)
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">
                                    {{ $newInsights->title_17 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Banking Services</h3>
                            @endif
                        </p>
                        @if ( $newInsights && $newInsights->description_17)
                            <p class="text-base font-arial text-justify">{{ $newInsights->description_17 }}</p>
                        @else
                            <p class="text-base font-arial text-justify">Checking and savings accounts Certificates of deposit (CDs) Personal loans and lines of
                                credit Mortgage lending and refinancing.</p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal17">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                </div>

                @if ($editModalVisible17)
                <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                        <h2 class="text-xl font-semibold mb-4"></h2>

                        <!-- Edit Form -->
                        <form wire:submit.prevent="updateTitle17Content">

                            <div class="flex justify-center mb-4">
                                @if ($createImages)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                @elseif ($this->NewInsights()?->title_17_image_path)
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('storage/' . $this->NewInsights()?->title_17_image_path) }}"
                                        alt="Current Image" />
                                @else
                                    <img class="rounded-lg w-full h-36 object-cover"
                                        src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                                @endif
                            </div>
                            <div class="mb-4">
                                <label for="createImages" class="block text-gray-700 font-medium mb-2">Upload New
                                    Image
                                </label>
                                <input type="file" id="createImages" wire:model="createImages"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                                @error('createImages')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="title17" class="block text-gray-700 font-medium mb-2">Title</label>
                                <input type="text" id="title17" wire:model="title17"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black">
                                @error('title17')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="des17"
                                    class="block text-gray-700 font-medium mb-2">Description</label>
                                <textarea id="des17" wire:model="des17"
                                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black"
                                    rows="4"></textarea>
                                @error('des17')
                                    <span class="text-red-600 text-sm">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex justify-end space-x-4">
                                <button type="button"
                                    class="bg-gray-300 text-gray-700 px-4 py-2 rounded shadow-lg hover:bg-gray-400"
                                    wire:click="closeEditModal17">
                                    Cancel
                                </button>
                                <button type="submit"
                                    class="bg-primary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif



            </div>
        </div>
    </section>
</div>
</div>

{{-- <script>
    // Listen for the Livewire browser event
    window.addEventListener('updateImageModal', () => {
        alert('Update Image Modal triggered!');
        // Add your custom modal logic here
    });
</script> --}}
