<div>
    <div class="w-full h-52 relative">
        @if ($this->ToolResources()?->main_image_path)
            <img class="w-full h-full object-cover" src="{{ asset('storage/' . $this->ToolResources()?->main_image_path) }}"
                 alt="image path" />
        @else
            <img class="w-full h-full object-cover" src="{{ asset('assets/images/tools1.jpg') }}"
                 alt="default image" />
        @endif
        <div class="absolute left-0 top-0 bg-black opacity-50 w-full h-full"></div>
        <div class="absolute left-1/2 top-1/2 z-10 -translate-x-1/2 -translate-y-1/2">
            <h1 class="text-2xl text-white font-bold italic font-arial">Tools & Resources</h1>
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
    
    @if ($ToolResourcesMainImageUpdateStatus)
        <div class="fixed inset-0 z-50 flex justify-center items-center bg-black bg-opacity-50">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-5">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Update Tool Resource Image</h3>
                    <button wire:click='closeUpdateImageModal' class="text-gray-600 hover:text-gray-800">
                        &times;
                    </button>
                </div>
                <div>
                    <div class="flex justify-center mb-4">
                        @if ($createImages)
                            <img class="rounded-lg w-full h-24 object-cover" src="{{ $createImages->temporaryUrl() }}"
                                 alt="Preview Image" />
                        @elseif ($this->ToolResources()?->main_image_path)
                            <img class="rounded-lg w-full h-24 object-cover"
                                 src="{{ asset('storage/' . $this->ToolResources()?->main_image_path) }}"
                                 alt="Current Image" />
                        @else
                            <img class="rounded-lg w-full h-24 object-cover"
                                 src="{{ asset('defaultImage/defaultImage.jpg') }}"
                                 alt="Default Image" />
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
    
    <!-- Tools & Resources Page -->
    <section class="max-w-7xl mx-auto py-10 px-6">
        <div class="grid grid-cols-1 gap-8">
            <!-- Calculators and Serviceability -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#calculators-serviceability" class="flex">
                    @if ($toolResources?->title_1_image_path)
                    <img src="{{ asset('storage/' . $toolResources->title_1_image_path) }}"
                            alt="Finance Insights - {{ $toolResources->title_1 ?? 'Calculators and Serviceability' }}"
                            class="h-auto w-1/2 object-cover">
                            @else
                            <img src="{{ asset('assets/images/tools3.jpg') }}" alt="Calculators and Serviceability"
                            class="h-auto w-1/2 object-cover">
                            @endif
                    <div class="p-6 w-1/2">
                        @if (isset($toolResources) && $toolResources->title_1)
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">{{ $toolResources->title_1 }}</h3>
                        @else
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Calculators and Serviceability</h3>
                        @endif
                        @if(isset($toolResources) && $toolResources->description_1)
                        <p class="text-base text-primary mb-4 font-arial">
                            {{ $toolResources->description_1}}
                        </p>
                        @else
                        <p class="text-base text-primary mb-4 font-arial">
                            Access our range of calculators to assess your financial serviceability, including mortgage calculators and investment analysis tools.
                        </p>
                        <p class="text-base text-primary font-arial">
                            These tools will help you understand your borrowing capacity and make informed financial decisions.
                        </p>
                        @endif<br>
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
                </a>
            </div>
            @if ($editModalVisible1)
            <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                    <h2 class="text-xl font-semibold mb-4"></h2>
                    <!-- Edit Form -->
                    <form wire:submit.prevent="updateTitle1Content">

                        <div class="flex justify-center mb-4">
                            @if ($createImages)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                            @elseif ($this->ToolResources()?->title_1_image_path)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ asset('storage/' . $this->ToolResources()?->title_1_image_path) }}"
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
        @endif

            <!-- Understanding Real Estate Investments -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#understanding-real-estate-investments" class="flex">
                    <div class="p-6 w-1/2">
                        @if (isset($toolResources) && $toolResources->title_2)
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">{{ $toolResources->title_2 }}</h3> 
                        @else
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Understanding Real Estate Investments</h3> 
                        @endif
                        @if( isset($toolResources) && $toolResources->description_2)
                        <p class="text-base text-primary mb-4 font-arial">
                            {{ $toolResources->description_2}}
                        </p>
                        @else
                        <p class="text-base text-primary mb-4 font-arial">
                            Explore detailed guides and resources on real estate investments to enhance your investment strategy.
                        </p>
                        <p class="text-base text-primary font-arial">
                            Learn about market trends, property evaluation, and how to build a successful real estate portfolio.
                        </p>
                        @endif
                        <br>

                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal2">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                    @if ($toolResources?->title_2_image_path)
                    <img src="{{ asset('storage/' . $toolResources->title_2_image_path) }}"
                            alt="Finance Insights - {{ $toolResources->title_2 ?? 'Understanding Real Estate Investments' }}"
                            class="h-auto w-1/2 object-cover">
                            @else
                            <img src="{{ asset('assets/images/tools4.jpg') }}" alt="Understanding Real Estate Investments"
                            class="h-auto w-1/2 object-cover">
                            @endif
                </a>
            </div>
            
            @if ($editModalVisible2)
            <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                    <h2 class="text-xl font-semibold mb-4"></h2>
                    <!-- Edit Form -->
                    <form wire:submit.prevent="updateTitle2Content">
                        <div class="flex justify-center mb-4">
                            @if ($createImages)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                            @elseif ($this->ToolResources()?->title_2_image_path)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ asset('storage/' . $this->ToolResources()?->title_2_image_path) }}"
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
                            <label for="title2" class="block text-gray-700 font-medium mb-2">Title</label>
                            <input type="text" id="title2" wire:model="title2"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                            @error('title2')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="des2" class="block text-gray-700 font-medium mb-2">Description</label>
                            <textarea id="des2" wire:model="des2"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary"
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
            <!-- Understanding Property Development -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#understanding-property-development" class="flex">
                     @if ($toolResources?->title_3_image_path)
                    <img src="{{ asset('storage/' . $toolResources->title_3_image_path) }}"
                            alt="Finance Insights - {{ $toolResources->title_3 ?? 'Understanding Property Development' }}"
                            class="h-auto w-1/2 object-cover">
                            @else
                            <img src="{{ asset('assets/images/tools5.jpg') }}" alt="Understanding Property Development"
                            class="h-auto w-1/2 object-cover">
                            @endif 
                    <div class="p-6 w-1/2">
                        @if(isset($toolResources) && $toolResources->title_3)
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">{{ $toolResources->title_3}}</h3>
                        @else
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Understanding Property Development</h3>
                        @endif
                        @if(isset($toolResources) && $toolResources->description_3)
                        <p class="text-base text-primary mb-4 font-arial">
                            {{ $toolResources->description_3}}
                        </p>
                        @else
                        <p class="text-base text-primary mb-4 font-arial">
                            Gain insights into property development processes, including project planning, financing, and execution.
                        </p>
                        <p class="text-base text-primary font-arial">
                            Our resources provide valuable information for both new and experienced property developers.
                        </p>
                        @endif
                        <br>
                    @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal3">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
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
                <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                    <h2 class="text-xl font-semibold mb-4"></h2>
                    <!-- Edit Form -->
                    <form wire:submit.prevent="updateTitle3Content">
                        <div class="flex justify-center mb-4">
                            @if ($createImages)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                            @elseif ($this->ToolResources()?->title_3_image_path)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ asset('storage/' . $this->ToolResources()?->title_3_image_path) }}"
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
                            <label for="title3" class="block text-gray-700 font-medium mb-2">Title</label>
                            <input type="text" id="title3" wire:model="title3"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                            @error('title3')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="des3" class="block text-gray-700 font-medium mb-2">Description</label>
                            <textarea id="des3" wire:model="des3"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary"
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

            <!-- Understanding Asset Finance -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#understanding-asset-finance" class="flex">
                    <div class="p-6 w-1/2">
                        @if(isset($toolResources) && $toolResources->title_4)
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">{{ $toolResources->title_4 }}</h3>
                        @else
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Understanding Asset Finance</h3>
                        @endif
                        @if(isset($toolResources) && $toolResources->description_4)
                        <p class="text-base text-primary mb-4 font-arial">
                            {{ $toolResources->description_4 }}
                        </p>
                        @else
                        <p class="text-base text-primary mb-4 font-arial">
                            Learn about asset finance options available for business investments, including equipment and machinery financing.
                        </p>
                        <p class="text-base text-primary font-arial">
                            Our resources cover various types of asset finance and how they can benefit your business.
                        </p>
                        @endif<br>
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal4">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                    @if ($toolResources?->title_4_image_path)
                    <img src="{{ asset('storage/' . $toolResources->title_4_image_path) }}"
                            alt="Finance Insights - {{ $toolResources->title_4 ?? 'Understanding Asset Finance' }}"
                            class="h-auto w-1/2 object-cover">
                            @else
                            <img src="{{ asset('assets/images/tools6.jpg') }}" alt="Understanding Asset Finance"
                            class="h-auto w-1/2 object-cover">
                            @endif       
                </a>
            </div>

            @if ($editModalVisible4)
            <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                    <h2 class="text-xl font-semibold mb-4"></h2>
                    <!-- Edit Form -->
                    <form wire:submit.prevent="updateTitle4Content">
                        <div class="flex justify-center mb-4">
                            @if ($createImages)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                            @elseif ($this->ToolResources()?->title_4_image_path)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ asset('storage/' . $this->ToolResources()?->title_4_image_path) }}"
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
                            <label for="title4" class="block text-gray-700 font-medium mb-2">Title</label>
                            <input type="text" id="title4" wire:model="title4"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                            @error('title4')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="des4" class="block text-gray-700 font-medium mb-2">Description</label>
                            <textarea id="des4" wire:model="des4"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary"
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

            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#home-loans" class="flex">
                     @if ($toolResources?->title_5_image_path)
                    <img src="{{ asset('storage/' . $toolResources->title_5_image_path) }}"
                            alt="Finance Insights - {{ $toolResources->title_5 ?? 'Home Loans' }}"
                            class="h-auto w-1/2 object-cover">
                            @else
                            <img src="{{ asset('assets/images/h3.jpg') }}" alt="Home Loans"
                            class="h-auto w-1/2 object-cover">
                            @endif 
                    <div class="p-6 w-1/2">
                        @if(isset($toolResources) && $toolResources->title_5)
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">{{ $toolResources->title_5}}</h3>
                        @else
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Home Loans</h3>
                        @endif
                        @if(isset($toolResources) && $toolResources->description_5)
                        <p class="text-base text-primary mb-4 font-arial">
                            {{ $toolResources->description_5 }}
                        </p>
                        @else
                        <p class="text-base text-primary mb-4 font-arial">
                            We can find the loan that best suits your needs and arrange a pre-approval, allowing you to feel confident throughout your home hunting journey.
                        </p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal5">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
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
                <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                    <h2 class="text-xl font-semibold mb-4"></h2>
                    <!-- Edit Form -->
                    <form wire:submit.prevent="updateTitle5Content">
                        <div class="flex justify-center mb-4">
                            @if ($createImages)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                            @elseif ($this->ToolResources()?->title_5_image_path)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ asset('storage/' . $this->ToolResources()?->title_5_image_path) }}"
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
                            <label for="title5" class="block text-gray-700 font-medium mb-2">Title</label>
                            <input type="text" id="title5" wire:model="title5"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                            @error('title5')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="des5" class="block text-gray-700 font-medium mb-2">Description</label>
                            <textarea id="des5" wire:model="des5"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary"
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


            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#investment-loans" class="flex">
                    <div class="p-6 w-1/2">
                        @if(isset($toolResources) && $toolResources->title_6)
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">{{ $toolResources->title_6}}</h3>
                        @else
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Investment Loans</h3>
                        @endif
                        @if(isset($toolResources) && $toolResources->description_6)
                        <p class="text-base text-primary mb-4 font-arial">
                            {{ $toolResources->description_6 }}
                        </p>
                        @else
                        <p class="text-base text-primary mb-4 font-arial">
                            We have all the resources to assist you with this process, so there is no need to sift through countless lenders, loans features and rates. That is what we do!
                        </p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal6">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                    @if(isset($toolResources) && $toolResources->title_6_image_path)
                    <img src="{{ asset('storage/' . $toolResources->title_6_image_path) }}"
                            alt="Finance Insights - {{ $toolResources->title_6 ?? 'Investment Loans' }}"
                            class="h-auto w-1/2 object-cover">
                            @else
                            <img src="{{ asset('assets/images/i4.jpg') }}" alt="Investment Loans"
                            class="h-auto w-1/2 object-cover">
                            @endif 
                </a>
            </div>
            @if ($editModalVisible6)
            <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                    <h2 class="text-xl font-semibold mb-4"></h2>
                    <!-- Edit Form -->
                    <form wire:submit.prevent="updateTitle6Content">
                        <div class="flex justify-center mb-4">
                            @if ($createImages)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                            @elseif ($this->ToolResources()?->title_6_image_path)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ asset('storage/' . $this->ToolResources()?->title_6_image_path) }}"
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
                            <label for="title6" class="block text-gray-700 font-medium mb-2">Title</label>
                            <input type="text" id="title6" wire:model="title6"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                            @error('title6')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="des6" class="block text-gray-700 font-medium mb-2">Description</label>
                            <textarea id="des6" wire:model="des6"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary"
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


            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#refinancing" class="flex">
                    @if(isset($toolResources) && $toolResources->title_7_image_path)
                    <img src="{{ asset('storage/' . $toolResources->title_7_image_path) }}"
                            alt="Finance Insights - {{ $toolResources->title_7 ?? 'Refinancing' }}"
                            class="h-auto w-1/2 object-cover">
                            @else
                            <img src="{{ asset('assets/images/rc1.jpg') }}" alt="Refinancing"
                            class="h-auto w-1/2 object-cover">
                            @endif 
                    <div class="p-6 w-1/2">
                        @if(isset($toolResources) && $toolResources->title_7)
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">{{ $toolResources->title_7}}</h3>
                        @else
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Refinancing</h3>
                        @endif
                        @if(isset($toolResources) && $toolResources->description_7)
                        <p class="text-base text-primary mb-4 font-arial">
                            {{ $toolResources->description_7}}
                        </p>
                        @else
                        <p class="text-base text-primary mb-4 font-arial">
                            We can talk you through the options of refinancing your current loan, whilst highlighting the savings and benefits associated with the process.
                        </p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal7">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                </a>
            </div>
            @if ($editModalVisible7)
            <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                    <h2 class="text-xl font-semibold mb-4"></h2>
                    <!-- Edit Form -->
                    <form wire:submit.prevent="updateTitle7Content">
                        <div class="flex justify-center mb-4">
                            @if ($createImages)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                            @elseif ($this->ToolResources()?->title_7_image_path)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ asset('storage/' . $this->ToolResources()?->title_7_image_path) }}"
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
                            <label for="title7" class="block text-gray-700 font-medium mb-2">Title</label>
                            <input type="text" id="title7" wire:model="title7"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                            @error('title7')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="des7" class="block text-gray-700 font-medium mb-2">Description</label>
                            <textarea id="des7" wire:model="des7"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary"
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
    
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#personal-loans" class="flex">
                    <div class="p-6 w-1/2">
                        @if(isset($toolResources) && $toolResources->title_8)
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">{{ $toolResources->title_8}}</h3>
                        @else
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Personal Loans</h3>
                        @endif
                        @if(isset($toolResources) && $toolResources->description_8)
                        <p class="text-base text-primary mb-4 font-arial">
                            {{ $toolResources->description_8}}
                        </p>
                        @else
                        <p class="text-base text-primary mb-4 font-arial">
                            Need a personal loan? Just give us a call so that we can discuss your needs. We can help find the right loan for you and begin your next steps together.
                        </p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal8">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                    @if( isset($toolResources) && $toolResources->title_8_image_path)
                    <img src="{{ asset('storage/' . $toolResources->title_8_image_path) }}"
                            alt="Finance Insights - {{ $toolResources->title_8 ?? 'Personal Loans' }}"
                            class="h-auto w-1/2 object-cover">
                            @else
                            <img src="{{ asset('assets/images/p3.jpg') }}" alt="Personal Loans"
                            class="h-auto w-1/2 object-cover">
                            @endif 
                </a>
            </div>
            @if ($editModalVisible8)
            <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                    <h2 class="text-xl font-semibold mb-4"></h2>
                    <!-- Edit Form -->
                    <form wire:submit.prevent="updateTitle8Content">
                        <div class="flex justify-center mb-4">
                            @if ($createImages)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                            @elseif ($this->ToolResources()?->title_8_image_path)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ asset('storage/' . $this->ToolResources()?->title_8_image_path) }}"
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
                            <label for="title8" class="block text-gray-700 font-medium mb-2">Title</label>
                            <input type="text" id="title8" wire:model="title8"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                            @error('title8')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="des8" class="block text-gray-700 font-medium mb-2">Description</label>
                            <textarea id="des8" wire:model="des8"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary"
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

            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#motor-vehicle" class="flex">
                    @if( isset($toolResources) && $toolResources->title_9_image_path)
                    <img src="{{ asset('storage/' . $toolResources->title_9_image_path) }}"
                            alt="Finance Insights - {{ $toolResources->title_9 ?? 'Motor Vehicle' }}"
                            class="h-auto w-1/2 object-cover">
                            @else
                            <img src="{{ asset('assets/images/motor2.jpg') }}" alt="Motor Vehicle"
                            class="h-auto w-1/2 object-cover">
                            @endif 
                    <div class="p-6 w-1/2">
                        @if(isset($toolResources) && $toolResources->title_9)
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">{{ $toolResources->title_9}}</h3>
                        @else
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Motor Vehicle</h3>
                        @endif
                        @if(isset($toolResources) && $toolResources->description_9)
                        <p class="text-base text-primary mb-4 font-arial">
                            {{ $toolResources->description_9 }}
                        </p>
                        @else
                        <p class="text-base text-primary mb-4 font-arial">
                            We can talk you through the options of refinancing your current loan, whilst highlighting the savings and benefits associated with the process.
                        </p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal9">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                </a>
            </div>
            @if ($editModalVisible9)
            <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                    <h2 class="text-xl font-semibold mb-4"></h2>
                    <!-- Edit Form -->
                    <form wire:submit.prevent="updateTitle9Content">
                        <div class="flex justify-center mb-4">
                            @if ($createImages)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                            @elseif ($this->ToolResources()?->title_9_image_path)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ asset('storage/' . $this->ToolResources()?->title_9_image_path) }}"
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
                            <label for="title9" class="block text-gray-700 font-medium mb-2">Title</label>
                            <input type="text" id="title9" wire:model="title9"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                            @error('title9')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="des9" class="block text-gray-700 font-medium mb-2">Description</label>
                            <textarea id="des9" wire:model="des9"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary"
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
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#commercial-finance" class="flex">
                    <div class="p-6 w-1/2">
                        @if(isset($toolResources) && $toolResources->title_10)
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">{{ $toolResources->title_10}}</h3>
                        @else
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Commercial Finance</h3>
                        @endif
                        @if(isset($toolResources) && $toolResources->description_10)
                        <p class="text-base text-primary mb-4 font-arial">
                            {{ $toolResources->description_10 }}
                        </p>
                        @else
                        <p class="text-base text-primary mb-4 font-arial">
                            Finding the right loan for your commercial asset can make a huge difference to your return on investment in the future. Let us help.
                        </p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal10">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                    @if( isset($toolResources) &&$toolResources->title_10_image_path)
                    <img src="{{ asset('storage/' . $toolResources->title_10_image_path) }}"
                            alt="Finance Insights - {{ $toolResources->title_10 ?? 'Commercial Finance' }}"
                            class="h-auto w-1/2 object-cover">
                            @else
                            <img src="{{ asset('assets/images/commercial2.jpg') }}" alt="Commercial Finance"
                            class="h-auto w-1/2 object-cover">
                            @endif 
                </a>
            </div>
            @if ($editModalVisible10)
            <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                    <h2 class="text-xl font-semibold mb-4"></h2>
                    <!-- Edit Form -->
                    <form wire:submit.prevent="updateTitle10Content">
                        <div class="flex justify-center mb-4">
                            @if ($createImages)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                            @elseif ($this->ToolResources()?->title_10_image_path)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ asset('storage/' . $this->ToolResources()?->title_10_image_path) }}"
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
                            <label for="title10" class="block text-gray-700 font-medium mb-2">Title</label>
                            <input type="text" id="title10" wire:model="title10"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                            @error('title10')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="des10" class="block text-gray-700 font-medium mb-2">Description</label>
                            <textarea id="des10" wire:model="des10"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary"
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
          
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#debt-consolidation" class="flex">
                    @if( isset($toolResources) && $toolResources->title_11_image_path)
                    <img src="{{ asset('storage/' .$toolResources->title_11_image_path) }}"alt="Finance Insights - {{ $toolResources->title_11 ?? 'Debt Consolidation' }}"class="h-auto w-1/2 object-cover">
                    @else
                        <img src="{{ asset('assets/images/d2.jpg') }}" alt="Debt Consolidation"
                        class="h-auto w-1/2 object-cover">
                    @endif 
                    <div class="p-6 w-1/2">
                        @if( isset($toolResources) && $toolResources->title_11)
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">{{ $toolResources->title_11}}</h3>
                        @else
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Debt Consolidation</h3>
                        @endif
                        @if(isset($toolResources) && $toolResources->description_11)
                        <p class="text-base text-primary mb-4 font-arial">
                            {{ $toolResources->description_11 }}
                        </p>
                        @else
                        <p class="text-base text-primary mb-4 font-arial">
                            Are your debts becoming unmanageable? We can help you consolidate them and take the weight off of your shoulders.
                        </p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal11">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                </a>
            </div>
            @if ($editModalVisible11)
            <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                    <h2 class="text-xl font-semibold mb-4"></h2>
                    <!-- Edit Form -->
                    <form wire:submit.prevent="updateTitle11Content">
                        <div class="flex justify-center mb-4">
                            @if ($createImages)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                            @elseif ($this->ToolResources()?->title_11_image_path)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ asset('storage/' . $this->ToolResources()?->title_11_image_path) }}"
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
                            <label for="title11" class="block text-gray-700 font-medium mb-2">Title</label>
                            <input type="text" id="title11" wire:model="title11"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                            @error('title11')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="des11" class="block text-gray-700 font-medium mb-2">Description</label>
                            <textarea id="des11" wire:model="des11"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary"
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

            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#budgeting" class="flex">
                    <div class="p-6 w-1/2">
                        @if(isset($toolResources) && $toolResources->title_12)
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">{{ $toolResources->title_12}}</h3>
                        @else
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Budgeting</h3>
                        @endif
                        @if(isset($toolResources) && $toolResources->description_12)
                        <p class="text-base text-primary mb-4 font-arial">
                           {{ $toolResources->description_12}}
                        </p>
                        @else
                        <p class="text-base text-primary mb-4 font-arial">
                            Need help budgeting for your future? Let us help by providing the right advice for you so you can reach your goals.
                        </p>
                        @endif
                        @can('edit-settings')
                        <button class="bg-secondary text-white px-4 py-2 rounded shadow-lg hover:bg-opacity-80"
                            wire:click="openEditModal12">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                        </button>
                        @endcan
                    </div>
                    @if(isset($toolResources) && $toolResources->title_12_image_path)
                    <img src="{{ asset('storage/' .$toolResources->title_12_image_path) }}"alt="Finance Insights - {{ $toolResources->title_12 ?? 'Budgeting' }}"class="h-auto w-1/2 object-cover">
                    @else
                        <img src="{{ asset('assets/images/budget1.jpg') }}" alt="Budgeting"
                        class="h-auto w-1/2 object-cover">
                    @endif 
                   
                </a>
            </div>

            @if ($editModalVisible12)
            <div class="fixed inset-0 bg-gray-800 bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg shadow-lg max-w-lg w-full p-6">
                    <h2 class="text-xl font-semibold mb-4"></h2>
                    <!-- Edit Form -->
                    <form wire:submit.prevent="updateTitle12Content">
                        <div class="flex justify-center mb-4">
                            @if ($createImages)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ $createImages->temporaryUrl() }}" alt="Preview Image" />
                            @elseif ($this->ToolResources()?->title_12_image_path)
                                <img class="rounded-lg w-full h-24 object-cover"
                                    src="{{ asset('storage/' . $this->ToolResources()?->title_12_image_path) }}"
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
                            <label for="title11" class="block text-gray-700 font-medium mb-2">Title</label>
                            <input type="text" id="title12" wire:model="title12"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                            @error('title12')
                                <span class="text-red-600 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label for="des12" class="block text-gray-700 font-medium mb-2">Description</label>
                            <textarea id="des12" wire:model="des12"
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary"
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



        </div>
    </section>

</div>
