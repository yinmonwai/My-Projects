<div>
    <div class="relative">
        <div class="text-2xl font-bold ms-10 my-5">
            <h3>Frequently Asked Question{{ $id }}</h3>
        </div>
        @forelse ($this->frequentlyAskedQuestion() as $item)
            <div class="ms-10 flex items-start">
                <div class="my-5">
                    @can('edit-settings')
                        <button class="p-3 bg-secondary" type="button" wire:click='accordionControl({{ $item->id }})'>
                            @if (isset($accordion[$item->id]) && $accordion[$item->id])
                                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                                </svg>
                            @else
                                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            @endif
                        </button>
                    @endcan
                </div>
                <div class="ms-5 my-5 w-full">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-xl">{{ $item->question }}</h3>
                        <div class="mt-2 ms-5">
                            @can('edit-settings')
                                <button class="text-primary border border-primary p-2 rounded-md hover:bg-primary hover:text-white mx-2" type="button"
                                        wire:click='openEditModal({{ $item->id }})'>
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                    </svg>
                                </button>
                                <button class="text-red-800 bg-transparent p-2 rounded-md border border-red-600 hover:text-white hover:bg-red-600 mx-2" type="button" wire:click='delete({{ $item->id }})'>
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                </button>
                            @endcan
                        </div>
                    </div>
                    <p class="my-5 text-justify @if (isset($accordion[$item->id]) && !$accordion[$item->id]) hidden @endif">
                        {{ $item->answer }}
                    </p>
                </div>
            </div>
        @empty
            <div class="ms-10">
                <span>There is no frequently asked question.</span>
            </div>
        @endforelse

        <div class="absolute right-16 top-0 z-30 flex">
            @can('edit-settings')
                <button class="bg-transparent border border-primary hover:bg-primary hover:text-white flex justify-center items-center rounded-lg focus:ring-green-900 mx-1 p-2"
                        type="button" wire:click='openCreateModal'>
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </button>
            @endcan
        </div>
    </div>

    {{-- modal area --}}
    @include('modal.home-create-frequenly-asked-question-modal')
    @include('modal.home-update-frequently-asked-question-modal')
</div>
