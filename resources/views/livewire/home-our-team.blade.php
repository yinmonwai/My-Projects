<div>
    <div class="bg-primary pb-5">
        <div class="text-center font-bold text-2xl text-slate-800 text-white py-5">
            <h3>Our Team</h3>
        </div>
        <div class="mt-5">
            <!-- Slider main container -->
            <div class="swiper px-20 w-full h-52">
                <!-- Additional required wrapper -->
                <div class="swiper-wrapper">
                    <!-- Slides -->
                    @foreach ($this->homeOurTeam() as $item)
                        <div class="swiper-slide">
                            <img class="w-full h-44 rounded-lg" src="{{ asset('storage/' . $item->our_team_img_path) }}"
                                 alt="our team image" />

                        </div>
                    @endforeach
                    ...
                </div>
                <!-- If we need pagination -->
                <div class="swiper-pagination"></div>

                <!-- If we need navigation buttons -->
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </div>

        <div class="text-white py-5 text-center">
            <p>{{ $this->homeOurTeam()[0]->our_team_description }}</p>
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

    </div>
    <script type="module">
        import Swiper from 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.mjs'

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
            slidesPerView: 3,
            spaceBetween: 30,
        });
    </script>
</div>
