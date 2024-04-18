<div>
    {{-- swiper  --}}
    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}">

    <div class="bg-primary pb-5 px-10">
        <div class="text-center font-bold text-2xl text-slate-800 text-white py-5">
            <h3>Our Team</h3>
        </div>
        <div class="mt-5">
            <!-- Slider main container -->
            <div class="swiper px-20 w-full h-52 ">
                <!-- Additional required wrapper -->
                <div class="swiper-wrapper">
                    <!-- Slides -->
                    @foreach ($this->homeOurTeam() as $item)
                        <div class="swiper-slide">
                            <img class="w-full h-44 rounded-lg" src="{{ asset('storage/' . $item->our_team_img_path) }}"
                                 alt="our team image" wire:click='openModal({{ $item->id }})' />
                        </div>
                    @endforeach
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
                <p wire:click='openEditModeDes'>{{ $this->homeOurTeam()[0]->our_team_description }}</p>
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
        @include('modal.ourteam-modal')
    </div>

    {{-- swiper  --}}
    <script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
    <script >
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
