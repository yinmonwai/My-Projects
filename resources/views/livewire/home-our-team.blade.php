<div>
    {{-- swiper  --}}
    <link href="{{ asset('assets/css/swiper-bundle.min.css') }}" rel="stylesheet">

    <div class="bg-primary pb-5 px-10 relative">
        <div class="absolute right-5 top-5  z-30 text-primary">
            <div class="flex items-center">
                <button class="text-white bg-green-600 rounded-md p-2 mr-3" type="button" wire:click='ourTeamModal'>
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </button>
                <button class="text-white bg-secondary rounded-md p-2" type="button" wire:click='openModal'>
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                </button>
            </div>
        </div>
        <div class="text-center font-bold text-2xl text-slate-800 text-white py-5">
            <h3>Our Team</h3>
        </div>
        <div class="mt-5">
            <!-- Slider main container -->
            <div class="swiper px-20 w-full h-52 " wire:ignore>
                <!-- Additional required wrapper -->
                <div class="swiper-wrapper">
                    <!-- Slides -->
                    @forelse ($this->homeOurTeam() as $item)
                        <div class="swiper-slide">
                            @if ($item->our_team_img_path)
                                <img class="w-full h-44 rounded-lg"
                                     src="{{ asset('storage/' . $item->our_team_img_path) }}" alt="our team image" />
                            @else
                                <img class="w-full h-44 rounded-lg" src="{{ asset('defaultImage/defaultImage.jpg') }}"
                                     alt="default image" />
                            @endif
                        </div>
                    @empty
                        iei
                    @endforelse
                </div>
                <!-- If we need pagination -->
                <div class="swiper-pagination"></div>

                <!-- If we need navigation buttons -->
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </div>

        <div class="text-white py-5 text-center">
            @if ($ourTeamDesStatus)
                <input class="border border-gray-600 py-2 w-1/2 px-2 text-gray-700" wire:model='description'
                       wire:keydown.enter='updateDes' />
            @else
                <p>
                    {{ isset($this->homeOurTeam()[0]) ? $this->homeOurTeam()[0]->our_team_description : 'No description is not added' }}
                </p>
            @endif
        </div>
        <div class="flex justify-center my-5">
            <div>
                <button class="mx-3 px-4 py-3 bg-secondary rounded-lg focus:border-secondary focus:ring-secondary text-white"
                        type="button">
                    Contact us
                </button>
                <button class="mx-3 px-4 py-3 bg-secondary rounded-lg focus:border-secondary focus:ring-secondary text-white"
                        type="button">
                    About us
                </button>
            </div>
        </div>

        {{-- modal area --}}
        @include('modal.home-ourteam-modal')
        @include('modal.home-create-ourTeam-modal')
    </div>

    {{-- swiper  --}}
    <script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
    <script>
        const swiper = new Swiper('.swiper', {
            // Optional parameters
            direction: 'horizontal',
            loop: true,

            // If we need pagination
            pagination: {
                el: '.swiper-pagination',
            },

            // Navigation arrows
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },

            autoHeight: true,
            slidesPerView: 4,
            spaceBetween: 10,
        });
    </script>
</div>
