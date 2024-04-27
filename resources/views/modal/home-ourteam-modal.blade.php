<!-- Main modal -->
@if ($ourTeamStatus)
    <div class="overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 max-h-full bg-[rgba(0,0,0,0.4)]"
         aria-hidden="true" tabindex="-1">
        <div class="relative p-4 w-full max-w-2xl max-h-full left-1/2 -translate-x-1/2">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t">
                    <h3 class="text-xl font-semibold text-gray-900">
                        Edit our team image
                    </h3>
                    <button class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                            type="button" wire:click='closeModal'>
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <div class="">
                    <div class="mt-5">
                        <livewire:success-alert />
                    </div>
                    <div class="px-5 py-3">
                        @foreach ($this->homeOurTeam() as $item)
                            <div class="relative my-3">
                                <div class="flex justify-center">
                                    @if ($item && isset($images[$item->id]))
                                        <img class="rounded-lg w-full" src="{{ $images[$item->id]->temporaryUrl() }}"
                                             alt="preview image" />
                                    @else
                                        @if ($item->our_team_img_path)
                                            <img class="rounded-lg w-full"
                                                 src="{{ asset('storage/' . $item->our_team_img_path) }}"
                                                 alt="Carousel's image {{ $item->id }}" />
                                        @else
                                            <img class="rounded-lg w-full"
                                                 src="{{ asset('defaultImage/defaultImage.jpg') }}"
                                                 alt="default image" />
                                        @endif
                                    @endif
                                </div>
                                <div
                                     class="w-14 h-14 bg-primary rounded-full border-3 border-white absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 flex justify-center items-center text-white z-10">
                                    <label for="file{{ $item->id }}">
                                        <svg class="w-6 h-6 cursor-pointer" xmlns="http://www.w3.org/2000/svg"
                                             fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                             stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                        </svg>
                                    </label>
                                    <input class="hidden" id="file{{ $item->id }}" type="file"
                                           wire:model='images.{{ $item->id }}' accept="image/*"
                                           wire:change='choosePhoto' />
                                </div>
                                <div
                                     class="absolute left-1/2 -translate-x-1/2 top-0  w-full h-full bg-black opacity-50 rounded-lg">
                                </div>
                            </div>
                        @endforeach
                            <div>
                                <textarea class="border border-gray-600 rounded-md focus:border-primary p-2 mt-3 w-full" type="text"
                                          wire:model='description' rows="5" cols="10"></textarea>
                            </div>
                        <!-- Modal footer -->
                        <div class="flex justify-end items-center p-4 md:p-5 border-t border-gray-200 rounded-b">
                            <button class="text-white bg-primary hover:bg-primary focus:ring-4 focus:outline-none focus:ring-primary font-medium rounded-lg text-sm px-5 py-2.5 text-center"
                                    type="button" wire:click='update'>Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
