<div>
    <div class="w-full h-52 relative">
        @if ($this->Solutions()?->main_image_path)
            <img class="w-full h-full object-cover" src="{{ asset('storage/' . $this->Solutions()?->main_image_path) }}"
                alt="image path" />
        @else
            <img class="w-full h-full object-cover" src="{{ asset('assets/images/solution_dennis.jpg') }}"
                alt="default image" />
        @endif
        <div class="absolute left-0 top-0 bg-black opacity-50 w-full h-full"></div>
        <div class="absolute left-1/2 top-1/2 z-10 -translate-x-1/2 -translate-y-1/2">
            <h1 class="text-2xl text-white font-bold italic font-arial">Solutions</h1>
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

    @if ($SolutionsMainImageUpdateStatus)
        <div class="fixed inset-0 z-50 flex justify-center items-center bg-black bg-opacity-50">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-5">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Update Solutions Image</h3>
                    <button wire:click='closeUpdateImageModal' class="text-gray-600 hover:text-gray-800">
                        &times;
                    </button>
                </div>
                <div>
                    <div class="flex justify-center mb-4">
                        @if ($createImages)
                            <img class="rounded-lg w-full h-24 object-cover" src="{{ $createImages->temporaryUrl() }}"
                                alt="Preview Image" />
                        @elseif ($this->Solutions()?->main_image_path)
                            <img class="rounded-lg w-full h-24 object-cover"
                                src="{{ asset('storage/' . $this->Solutions()?->main_image_path) }}"
                                alt="Current Image" />
                        @else
                            <img class="rounded-lg w-full h-24 object-cover"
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
        <!-- Solutions Page -->
        <section class="max-w-7xl mx-auto py-10 px-6">
            <h2 class="text-4xl font-semibold mb-12 text-primary font-arial uppercase">Our Solutions</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Home & Investment Loans -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow">
                    <a href="#construction-development" class="block">
                        @if ($solutions?->title_1_image_path)
                            <img src="{{ asset('storage/' . $solutions->title_1_image_path) }}"
                                alt="Construction & Development" class="w-full h-48 object-cover">
                        @else
                            <img src="{{ asset('assets/images/defaultImage.jpg') }}" alt="Construction & Development"
                                class="w-full h-48 object-cover">
                        @endif
                        <div class="p-6">
                            @if (isset($solutions) && $solutions->title_1)
                                <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">
                                    {{ $solutions->title_1 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Construction &
                                    Development</h3>
                            @endif
                             @if (isset($solutions) && $solutions->description_1)
                                    <div class="trix-editor" style="list-style-type: disc; padding-left: 1.5rem;">
                                  
                                    {!! $solutions->description_1 !!}
                                </div>
                            
                            @else 
                                <p class="text-md text-primary mb-4 font-arial">
                                    Our Construction & Development solutions offer comprehensive services for various
                                    types of construction projects.
                                </p>
                                <ul class="list-disc text-base ml-4 text-primary font-arial">
                                    <li><strong>Townhouses & Duplex:</strong> Quality housing with modern design.</li>
                                    <li><strong>Medium Density & Apartments:</strong> Efficient space utilization with
                                        high-end amenities.</li>
                                    <li><strong>Land Subdivision & Civil Contracting:</strong> Expert services for land
                                        development and infrastructure.</li>
                                </ul>
                            @endif
                            @can('edit-settings')
                                <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                                    wire:click="openEditModal1">
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                    </svg>
                                </button>
                            @endcan
                        </div>
                    </a>
                </div>
                {{-- @if ($editModalVisible1)
                <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                        <h2 class="text-xl font-semibold mb-4"></h2>
                        <!-- Edit Form -->
                        <form wire:submit.prevent="updateTitle1Content">
    
                            <div class="flex justify-center mb-4">
                                @if ($createImages)
                                    <img class="rounded-lg w-full h-24 object-cover"
                                        src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                @elseif ($this->Solutions()?->title_1_image_path)
                                    <img class="rounded-lg w-full h-24 object-cover"
                                        src="{{ asset('storage/' . $this->Solutions()?->title_1_image_path) }}"
                                        alt="Current Image" />
                                @else
                                    <img class="rounded-lg w-full h-24 object-cover"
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
            @endif --}}
                @if ($editModalVisible1)
                    <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                        <div class="bg-white rounded-lg shadow-lg  max-h-[90%] overflow-y-auto rounded shadow-lg p-6">
                            <h2 class="text-xl font-semibold mb-4">Edit Title and Description</h2>
                            <!-- Edit Form -->
                            <form wire:submit.prevent="updateTitle1Content">
                                <div class="flex justify-center mb-4">
                                    @if ($createImages)
                                        <img class="rounded-lg w-full h-24 object-cover"
                                            src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                    @elseif ($this->Solutions()?->title_1_image_path)
                                        <img class="rounded-lg w-full h-24 object-cover"
                                            src="{{ asset('storage/' . $this->Solutions()?->title_1_image_path) }}"
                                            alt="Current Image" />
                                    @else
                                        <img class="rounded-lg w-full h-24 object-cover"
                                            src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                                    @endif
                                </div>
                                <div class="mb-4">
                                    <label for="createImages" class="block text-gray-700 font-medium mb-2">Upload New
                                        Image</label>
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
                                <div class="trix-editor" style="list-style-type: disc; padding-left: 1.5rem;">
                                    <div class="mb-4">
                                        <label for="des1"
                                            class="block text-gray-700 font-medium mb-2">Description</label>
                                        <div wire:ignore>
                                            <input id="des1" type="hidden" name="des1"
                                                value="{{ $des1 }}">
                                            <trix-editor input="des1"></trix-editor>
                                        </div>
                                        @error('des1')
                                            <span class="text-red-600 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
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
                <script>
                    document.addEventListener('trix-change', function(event) {
                        @this.set('des1', event.target.value);
                    });
                </script>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow">
                    <a href="#home-investment-loans" class="block">
                        @if ($solutions?->title_2_image_path)
                            <img src="{{ asset('storage/' . $solutions->title_2_image_path) }}"
                                alt="Home & Investment Loans" class="w-full h-48 object-cover">
                        @else
                            <img src="{{ asset('assets/images/defaultImage.jpg') }}" alt="Home & Investment Loans"
                                class="w-full h-48 object-cover">
                        @endif
                        <div class="p-6">
                            @if (isset($solutions) && $solutions->title_2)
                                <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">
                                    {{ $solutions->title_2 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Home & Investment Loans</h3>
                            @endif
                             @if (isset($solutions) && $solutions->description_2)
                                    <div class="trix-editor" style="list-style-type: disc; padding-left: 1.5rem;">
                                  
                                    {!! $solutions->description_2 !!}
                                </div>
                            
                            @else 
                                <p class="text-md text-primary mb-4 font-arial">
                                    Discover flexible loan options to help you purchase or invest in property.
                                </p>
                                <ul class="list-disc text-base ml-4 text-primary font-arial">
                                    <li><strong>Buy your 1st Home:</strong> Tailored solutions for first-time home
                                        buyers.</li>
                                    <li><strong>Buy your next Home:</strong> Upgrade or relocate with ease.</li>
                                    <li><strong>Investment Property Loans:</strong> Finance your next investment
                                        property.</li>
                                    <li><strong>SMSF Loans:</strong> Leverage your self-managed super fund for property
                                        investment.</li>
                                </ul>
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
                    </a>
                </div>
                @if ($editModalVisible2)
                    <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                        <div class="bg-white rounded-lg shadow-lg  max-h-[90%] overflow-y-auto rounded shadow-lg p-6">
                            <h2 class="text-xl font-semibold mb-4"></h2>

                            <!-- Edit Form -->
                            <form wire:submit.prevent="updateTitle2Content">

                                <div class="flex justify-center mb-4">
                                    @if ($createImages)
                                        <img class="rounded-lg w-full h-24 object-cover"
                                            src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                    @elseif ($this->solutions()?->title_2_image_path)
                                        <img class="rounded-lg w-full h-24 object-cover"
                                            src="{{ asset('storage/' . $this->solutions()?->title_2_image_path) }}"
                                            alt="Current Image" />
                                    @else
                                        <img class="rounded-lg w-full h-24 object-cover"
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
                                {{-- <div class="trix-editor" style="list-style-type: disc; padding-left: 1.5rem;">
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
                            </div> --}}
                            <div class="trix-editor" style="list-style-type: disc; padding-left: 1.5rem;">
                                <div class="mb-4">
                                    <label for="des2"
                                        class="block text-gray-700 font-medium mb-2">Description</label>
                                    <div wire:ignore>
                                        <input id="des2" type="hidden" name="des2"
                                            value="{{ $des2 }}">
                                        <trix-editor input="des2"></trix-editor>
                                    </div>
                                    @error('des2')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>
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
                <script>
                    document.addEventListener('trix-change', function(event) {
                        @this.set('des2', event.target.value);
                    });
                </script>

                <!-- Commercial & Asset Finance -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow">
                    <a href="#commercial-asset-finance" class="block">
                        @if ($solutions?->title_3_image_path)
                            <img src="{{ asset('storage/' . $solutions->title_3_image_path) }}"
                                alt="Commercial & Asset Finance" class="w-full h-48 object-cover">
                        @else
                            <img src="{{ asset('assets/images/defaultImage.jpg') }}" alt="Commercial & Asset Finance"
                                class="w-full h-48 object-cover">
                        @endif
                        <div class="p-6">
                            @if (isset($solutions) && $solutions->title_3)
                                <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">
                                    {{ $solutions->title_3 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Commercial & Asset
                                    Finance</h3>
                            @endif
                            {{-- @if (isset($solutions) && $solutions->description_3)
                                <p class="text-base text-primary mb-4 font-arial">
                                    {{ $solutions->description_3 }}
                                </p> --}}
                                @if (isset($solutions) && $solutions->description_2)
                                    <div class="trix-editor" style="list-style-type: disc; padding-left: 1.5rem;">
                                  
                                    {!! $solutions->description_3 !!}
                                </div>
                            
                            @else
                                <p class="text-base text-primary mb-4 font-arial">
                                    Finance solutions designed to support your commercial operations and asset
                                    acquisition.
                                </p>
                                <ul class="list-disc text-base ml-4 text-primary font-arial">
                                    <li><strong>Working Capital & Trade Finance:</strong> Manage your day-to-day
                                        operations and trade activities.</li>
                                    <li><strong>Commercial Investment Loans:</strong> Finance large-scale commercial
                                        investments.</li>
                                    <li><strong>Asset & Equipment Finance:</strong> Acquire and maintain essential
                                        business assets.</li>
                                </ul>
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
                    </a>
                </div>
                @if ($editModalVisible3)
                    <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                        <div class="bg-white rounded-lg shadow-lg  max-h-[90%] overflow-y-auto rounded shadow-lg p-6">
                            <h2 class="text-xl font-semibold mb-4"></h2>

                            <!-- Edit Form -->
                            <form wire:submit.prevent="updateTitle3Content">

                                <div class="flex justify-center mb-4">
                                    @if ($createImages)
                                        <img class="rounded-lg w-full h-24 object-cover"
                                            src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                    @elseif ($this->solutions()?->title_3_image_path)
                                        <img class="rounded-lg w-full h-24 object-cover"
                                            src="{{ asset('storage/' . $this->solutions()?->title_3_image_path) }}"
                                            alt="Current Image" />
                                    @else
                                        <img class="rounded-lg w-full h-24 object-cover"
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

                                {{-- <div class="mb-4">
                                    <label for="des3"
                                        class="block text-gray-700 font-medium mb-2">Description</label>
                                    <textarea id="des3" wire:model="des3"
                                        class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black"
                                        rows="4"></textarea>
                                    @error('des3')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div> --}}
                                <div class="trix-editor" style="list-style-type: disc; padding-left: 1.5rem;">
                                    <div class="mb-4">
                                        <label for="des3"
                                            class="block text-gray-700 font-medium mb-2">Description</label>
                                        <div wire:ignore>
                                            <input id="des3" type="hidden" name="des3"
                                                value="{{ $des3 }}">
                                            <trix-editor input="des3"></trix-editor>
                                        </div>
                                        @error('des3')
                                            <span class="text-red-600 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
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
                <script>
                    document.addEventListener('trix-change', function(event) {
                        @this.set('des3', event.target.value);
                    });
                </script>


                <!-- Private Debt & Equity -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow">
                    <a href="#private-debt-equity" class="block">
                        @if ($solutions?->title_4_image_path)
                            <img src="{{ asset('storage/' . $solutions->title_4_image_path) }}"
                                alt="Private Debt & Equity" class="w-full h-48 object-cover">
                        @else
                            <img src="{{ asset('assets/images/defaultImage.jpg') }}" alt="Private Debt & Equity"
                                class="w-full h-48 object-cover">
                        @endif
                        <div class="p-6">
                            @if (isset($solutions) && $solutions->title_4)
                                <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">
                                    {{ $solutions->title_4 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Private Debt & Equity
                                </h3>
                            @endif
                            {{-- @if (isset($solutions) && $solutions->description_4)
                                <p class="text-base text-primary mb-4 font-arial">
                                    {{ $solutions->description_4 }}
                                </p> --}}
                                @if (isset($solutions) && $solutions->description_4)
                                <div class="trix-editor" style="list-style-type: disc; padding-left: 1.5rem;">
                              
                                {!! $solutions->description_4 !!}
                            </div>
                            @else
                                <p class="text-base text-primary mb-4 font-arial">
                                    Access bespoke private debt and equity solutions tailored to your financial needs.
                                </p>
                                <p class="text-base text-primary font-arial">
                                    Whether you're seeking growth capital, strategic partnerships, or bespoke financing
                                    solutions, we have the expertise to support your objectives.
                                </p>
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
                    </a>
                </div>
                @if ($editModalVisible4)
                    <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                        <div class="bg-white rounded-lg shadow-lg  max-h-[90%] overflow-y-auto rounded shadow-lg p-6">
                            <h2 class="text-xl font-semibold mb-4"></h2>

                            <!-- Edit Form -->
                            <form wire:submit.prevent="updateTitle4Content">

                                <div class="flex justify-center mb-4">
                                    @if ($createImages)
                                        <img class="rounded-lg w-full h-24 object-cover"
                                            src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                    @elseif ($this->solutions()?->title_4_image_path)
                                        <img class="rounded-lg w-full h-24 object-cover"
                                            src="{{ asset('storage/' . $this->solutions()?->title_4_image_path) }}"
                                            alt="Current Image" />
                                    @else
                                        <img class="rounded-lg w-full h-24 object-cover"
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

                                {{-- <div class="mb-4">
                                    <label for="des4"
                                        class="block text-gray-700 font-medium mb-2">Description</label>
                                    <textarea id="des4" wire:model="des4"
                                        class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black"
                                        rows="4"></textarea>
                                    @error('des4')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div> --}}

                                <div class="trix-editor" style="list-style-type: disc; padding-left: 1.5rem;">
                                    <div class="mb-4">
                                        <label for="des4"
                                            class="block text-gray-700 font-medium mb-2">Description</label>
                                        <div wire:ignore>
                                            <input id="des4" type="hidden" name="des4"
                                                value="{{ $des4 }}">
                                            <trix-editor input="des4"></trix-editor>
                                        </div>
                                        @error('des4')
                                            <span class="text-red-600 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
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
                <script>
                    document.addEventListener('trix-change', function(event) {
                        @this.set('des4', event.target.value);
                    });
                </script>

                <!-- 2nd Mortgages & Caveat Loans -->
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow">
                    <a href="#second-mortgages-caveat-loans" class="block">
                        @if ($solutions?->title_5_image_path)
                            <img src="{{ asset('storage/' . $solutions->title_5_image_path) }}"
                                alt="2nd Mortgages & Caveat Loans" class="w-full h-48 object-cover">
                        @else
                            <img src="{{ asset('assets/images/defaultImage.jpg') }}" alt="2nd Mortgages & Caveat Loans"
                                class="w-full h-48 object-cover">
                        @endif
                        <div class="p-6">
                            @if (isset($solutions) && $solutions->title_5)
                                <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">
                                    {{ $solutions->title_5 }}</h3>
                            @else
                                <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Second Mortgages &
                                    Caveat Loans</h3>
                            @endif
                            {{-- @if (isset($solutions) && $solutions->description_5)
                                <p class="text-base text-primary mb-4 font-arial">
                                    {{ $solutions->description_5 }}
                                </p> --}}
                                @if (isset($solutions) && $solutions->description_5)
                                <div class="trix-editor" style="list-style-type: disc; padding-left: 1.5rem;">
                              
                                {!! $solutions->description_5 !!}
                            </div>
                            @else
                                <p class="text-base text-primary mb-4 font-arial">
                                    Flexible funding options to meet diverse financial needs through 2nd mortgages and
                                    caveat loans.
                                </p>
                                <p class="text-base text-primary font-arial">
                                    Ideal for various purposes including debt consolidation, home improvements, or
                                    funding business ventures.
                                </p>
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
                    </a>
                </div>


                @if ($editModalVisible5)
                    <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                        <div class="bg-white rounded-lg shadow-lg  max-h-[90%] overflow-y-auto rounded shadow-lg p-6">
                            <h2 class="text-xl font-semibold mb-4"></h2>

                            <!-- Edit Form -->
                            <form wire:submit.prevent="updateTitle5Content">

                                <div class="flex justify-center mb-4">
                                    @if ($createImages)
                                        <img class="rounded-lg w-full h-24 object-cover"
                                            src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                                    @elseif ($this->solutions()?->title_5_image_path)
                                        <img class="rounded-lg w-full h-24 object-cover"
                                            src="{{ asset('storage/' . $this->solutions()?->title_5_image_path) }}"
                                            alt="Current Image" />
                                    @else
                                        <img class="rounded-lg w-full h-24 object-cover"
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

                                {{-- <div class="mb-4">
                                    <label for="des5"
                                        class="block text-gray-700 font-medium mb-2">Description</label>
                                    <textarea id="des5" wire:model="des5"
                                        class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary text-black"
                                        rows="4"></textarea>
                                    @error('des5')
                                        <span class="text-red-600 text-sm">{{ $message }}</span>
                                    @enderror
                                </div> --}}
                                <div class="trix-editor" style="list-style-type: disc; padding-left: 1.5rem;">
                                    <div class="mb-4">
                                        <label for="des5"
                                            class="block text-gray-700 font-medium mb-2">Description</label>
                                        <div wire:ignore>
                                            <input id="des5" type="hidden" name="des5"
                                                value="{{ $des5 }}">
                                            <trix-editor input="des5"></trix-editor>
                                        </div>
                                        @error('des5')
                                            <span class="text-red-600 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>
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
                <script>
                    document.addEventListener('trix-change', function(event) {
                        @this.set('des5', event.target.value);
                    });
                </script>

            </div>
        </section>
    </div>
</div>
