<div>
    <div class="w-full h-52 relative">
        {{-- @if ($this->newsinsights()?->main_image_path)
            <img class="w-full h-full object-cover" src="{{ asset('storage/' . $this->aboutus?->main_image_path) }}"
                 alt="image path" />
        @else --}}
            <img class="w-full h-full object-cover" src="{{ asset('assets/images/tools1.jpg') }}"
                 alt="default image" />
        {{-- @endif --}}
        <div class="absolute left-0 top-0 bg-black opacity-50 w-full h-full"></div>
        <div class="absolute left-1/2 top-1/2  z-10 -translate-x-1/2 -translate-y-1/2">
            <h1 class="text-2xl text-white font-bold italic font-arial">Tools & Resources</h1>
        </div>
        <div class="absolute right-16 top-5 z-30 text-white">
            @can('edit-settings')
                <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                        wire:click='updateImageModal'>
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                </button>
            @endcan
        </div>
    </div>
    <!-- Tools & Resources Page -->
    <section class="max-w-7xl mx-auto py-10 px-6">
        <div class="grid grid-cols-1 gap-8">
            <!-- Calculators and Serviceability -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#calculators-serviceability" class="flex">
                    <img src="{{ asset('assets/images/tools3.jpg') }}" alt="Calculators and Serviceability" class="h-auto w-1/2 object-cover">
                    <div class="p-6 w-1/2">
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Calculators and Serviceability</h3>
                        <p class="text-base text-primary mb-4 font-arial">
                            Access our range of calculators to assess your financial serviceability, including mortgage calculators and investment analysis tools.
                        </p>
                        <p class="text-base text-primary font-arial">
                            These tools will help you understand your borrowing capacity and make informed financial decisions.
                        </p>
                    </div>
                </a>
            </div>

            <!-- Understanding Real Estate Investments -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#understanding-real-estate-investments" class="flex">
                    <div class="p-6 w-1/2">
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Understanding Real Estate Investments</h3>
                        <p class="text-base text-primary mb-4 font-arial">
                            Explore detailed guides and resources on real estate investments to enhance your investment strategy.
                        </p>
                        <p class="text-base text-primary font-arial">
                            Learn about market trends, property evaluation, and how to build a successful real estate portfolio.
                        </p>
                    </div>
                    <img src="{{ asset('assets/images/tools4.jpg') }}" alt="Understanding Real Estate Investments" class="h-auto w-1/2 object-cover">
                </a>
            </div>

            <!-- Understanding Property Development -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#understanding-property-development" class="flex">
                    <img src="{{ asset('assets/images/tools5.jpg') }}" alt="Understanding Property Development" class="h-auto w-1/2 object-cover">
                    <div class="p-6 w-1/2">
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Understanding Property Development</h3>
                        <p class="text-base text-primary mb-4 font-arial">
                            Gain insights into property development processes, including project planning, financing, and execution.
                        </p>
                        <p class="text-base text-primary font-arial">
                            Our resources provide valuable information for both new and experienced property developers.
                        </p>
                    </div>
                </a>
            </div>

            <!-- Understanding Asset Finance -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#understanding-asset-finance" class="flex">
                    <div class="p-6 w-1/2">
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Understanding Asset Finance</h3>
                        <p class="text-base text-primary mb-4 font-arial">
                            Learn about asset finance options available for business investments, including equipment and machinery financing.
                        </p>
                        <p class="text-base text-primary font-arial">
                            Our resources cover various types of asset finance and how they can benefit your business.
                        </p>
                    </div>
                    <img src="{{ asset('assets/images/tools6.jpg') }}" alt="Understanding Asset Finance" class="h-auto w-1/2 object-cover">
                </a>
            </div>

            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#home-loans" class="flex">
                    <img src="{{ asset('assets/images/h3.jpg') }}" alt="home loans" class="h-auto w-1/2 object-cover">
                    <div class="p-6 w-1/2">
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Home Loans</h3>
                        <p class="text-base text-primary mb-4 font-arial">
                            We can find the loan that best suits your needs and arrange a pre-approval, allowing you to feel confident throughout your home hunting journey.
                        </p>
                    </div>
                </a>
            </div>


            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#investment-loans" class="flex">
                    <div class="p-6 w-1/2">
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Investment Loans</h3>
                        <p class="text-base text-primary mb-4 font-arial">
                            We have all the resources to assist you with this process, so there is no need to sift through countless lenders, loans features and rates. That is what we do!
                        </p>
                    </div>
                    <img src="{{ asset('assets/images/i4.jpg') }}" alt="Investment Loans" class="h-auto w-1/2 object-cover">
                </a>
            </div>

            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#refinancing" class="flex">
                    <img src="{{ asset('assets/images/rc1.jpg') }}" alt="Refinancing" class="h-auto w-1/2 object-cover">
                    <div class="p-6 w-1/2">
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Refinancing</h3>
                        <p class="text-base text-primary mb-4 font-arial">
                            We can talk you through the options of refinancing your current loan, whilst highlighting the savings and benefits associated with the process.
                        </p>
                    </div>
                </a>
            </div>
    
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#personal-loans" class="flex">
                    <div class="p-6 w-1/2">
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Personal Loans</h3>
                        <p class="text-base text-primary mb-4 font-arial">
                            Need a personal loan? Just give us a call so that we can discuss your needs. We can help find the right loan for you and begin your next steps together.
                        </p>
                    </div>
                    <img src="{{ asset('assets/images/p3.jpg') }}" alt="Personal Loans" class="h-auto w-1/2 object-cover">
                </a>
            </div>

            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#motor-vehicle" class="flex">
                    <img src="{{ asset('assets/images/motor2.jpg') }}" alt="Motor Vehicle" class="h-auto w-1/2 object-cover">
                    <div class="p-6 w-1/2">
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Motor Vehicle</h3>
                        <p class="text-base text-primary mb-4 font-arial">
                            We can talk you through the options of refinancing your current loan, whilst highlighting the savings and benefits associated with the process.
                        </p>
                    </div>
                </a>
            </div>

            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#commercial-finance" class="flex">
                    <div class="p-6 w-1/2">
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Commercial Finance</h3>
                        <p class="text-base text-primary mb-4 font-arial">
                            Finding the right loan for your commercial asset can make a huge difference to your return on investment in the future. Let us help.
                        </p>
                    </div>
                    <img src="{{ asset('assets/images/commercial2.jpg') }}" alt="Commercial Finance" class="h-auto w-1/2 object-cover">
                </a>
            </div>

            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#debt-consolidation" class="flex">
                    <img src="{{ asset('assets/images/d2.jpg') }}" alt="Debt Consolidation" class="h-auto w-1/2 object-cover">
                    <div class="p-6 w-1/2">
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Debt Consolidation</h3>
                        <p class="text-base text-primary mb-4 font-arial">
                            Are your debts becoming unmanageable? We can help you consolidate them and take the weight off of your shoulders.
                        </p>
                    </div>
                </a>
            </div>

            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-2xl transition-shadow flex">
                <a href="#budgeting" class="flex">
                    <div class="p-6 w-1/2">
                        <h3 class="text-2xl font-semibold mb-4 text-secondary font-arial">Budgeting</h3>
                        <p class="text-base text-primary mb-4 font-arial">
                            Need help budgeting for your future? Let us help by providing the right advice for you so you can reach your goals.
                        </p>
                    </div>
                    <img src="{{ asset('assets/images/budget1.jpg') }}" alt="Budgeting" class="h-auto w-1/2 object-cover">
                </a>
            </div>
        </div>
    </section>

</div>
