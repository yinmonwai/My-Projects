<div>
    @if ($sidebarStatus)
    <div
         class="overflow-y-auto overflow-x-auto fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-full max-h-full bg-sidebar-color">
        <div class="absolute left-0 top-0 p-4 w-full max-w-[400px]  bg-white">
            <div class="text-end">
                <button type="button" wire:click='closeSidebar'>
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            {{-- alert section --}}
            <div>
                <livewire:success-alert />
            </div>

            <div>
                {{ $carouselId }}
            </div>
        </div>
    </div>
    @endif
</div>

