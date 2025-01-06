<div>
    <div class="w-full h-52 relative">
 @if ($newinsightsMainImageUpdateStatus)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50">
            <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-lg">
                <div class="flex justify-between items-center border-b pb-4">
                    <h3 class="text-lg font-semibold">Update Image</h3>
                    <button wire:click="closeUpdateImageModal" class="text-gray-500 hover:text-gray-800">
                        &times;
                    </button>
                </div>
                <div class="py-4">
                    @if ($createImages)
                        <img src="{{ $createImages->temporaryUrl() }}" alt="Preview" class="w-full h-36 object-cover rounded-md">
                    @elseif ($this->newinsights()?->main_image_path)
                        <img src="{{ asset('storage/' . $this->newinsights()?->main_image_path) }}" alt="Current Image" class="w-full h-36 object-cover rounded-md">
                    @else
                        <img src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" class="w-full h-36 object-cover rounded-md">
                    @endif
                    <input type="file" wire:model="createImages" accept="image/*" class="mt-4">
                    @error('createImages') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="flex justify-end mt-4">
                    <button wire:click="updateImage" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Save
                    </button>
                </div>
            </div>
        </div>
    @endif

        <div class="absolute left-0 top-0 bg-black opacity-50 w-full h-full"></div>
        <div class="absolute left-1/2 top-1/2  z-10 -translate-x-1/2 -translate-y-1/2">
            <h1 class="text-2xl text-white font-bold italic font-arial">News & Insights</h1>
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
    <div class="w-full bg-white">
        <!-- Monthly Newsletter Section -->
        <section class="mb-7 max-w-6xl mx-auto py-5">
            <h2 class="text-4xl font-semibold mb-6 font-arial uppercase">
                <span class="text-primary">Monthly Finance Newsletter -</span>
                <span class="text-secondary">August 2024</span>
            </h2>
            <div class="bg-primary p-8 rounded-lg shadow-lg">
                <div class="flex flex-row items-center">
                    <!-- Example Finance Image -->
                    <img src="{{asset('assets/images/news1.jpg')}}" alt="Finance Insights - August 2024" class="w-1/2 rounded-lg mr-8 shadow-lg">
                    <div class="text-white font-arial w-1/2">
                        <p class="text-md mb-4">
                            Welcome to the August 2024 edition of our Monthly Finance Newsletter. This month, we dive into the latest trends impacting the financial markets and explore new opportunities for growth and investment.
                        </p>
                        <h3 class="text-xl font-semibold mb-2 text-secondary">Inside This Issue:</h3>
                        <ul class="list-disc list-inside mb-6 text-md">
                            <li>Market Analysis: How inflation is shaping the global economy</li>
                            <li>Investment Spotlight: Emerging markets to watch in 2024</li>
                            <li>Expert Opinion: Navigating the volatile cryptocurrency landscape</li>
                            <li>Feature Article: The future of sustainable finance</li>
                        </ul>
                        <p class="text-md font-semibold text-secondary">
                            Stay informed and make smarter financial decisions with our expert insights. Don't miss out on this month's in-depth analysis and practical advice.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        {{-- mortgage brokers --}}
        <section class="mb-16 max-w-6xl mx-auto">
            <h2 class="text-4xl font-semibold mb-6 text-primary font-arial uppercase">Mortgage Brokers</h2>
            <div class="bg-primary p-8 rounded-lg shadow-lg text-white">
                <p class="text-md mb-6 font-arial font-semibold">
                </p>
                <div class="space-y-8">
                    <div class="flex items-start">
                        <img src="{{asset('assets/images/m5.jpg')}}" alt="Market Trends" class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                        <div class="w-2/3 pl-6">
                            <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Market Trends</h3>
                            <p class="text-base font-arial text-justify">
                                Mortgage brokers are expected to see a steady demand for their services as interest rates fluctuate. A potential increase in first home buyers and refinancing activities may boost their business.
                            </p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <img src="{{asset('assets/images/regular1.jpg')}}" alt="Regulatory Changes" class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                        <div class="w-2/3 pl-6">
                            <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Regulatory Changes</h3>
                            <p class="text-base font-arial text-justify">
                                Continued regulatory scrutiny may require brokers to adapt their practices, emphasizing compliance and transparency.
                                Technology Integration: Increased use of digital platforms and tools will streamline the mortgage application process, enhancing customer experience.

                            </p>
                        </div>
                    </div>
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
                        <img src="{{asset('assets/images/a1.jpg')}}" alt="Affordability Challenges" class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                        <div class="w-2/3 pl-6">
                            <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Affordability Challenges</h3>
                            <p class="text-base font-arial text-justify">
                                First home buyers may face ongoing challenges due to rising property prices and interest rates, potentially leading to decreased affordability.
                            </p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <img src="{{asset('assets/images/g3.jpg')}}" alt="Government Incentives" class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                        <div class="w-2/3 pl-6">
                            <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Government Incentives</h3>
                            <p class="text-base font-arial text-justify">
                                Initiatives like grants or concessions may encourage first-time buyers, but their effectiveness will depend on market conditions.
                            </p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <img src="{{asset('assets/images/me2.jpg')}}" alt="Market Entry" class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                        <div class="w-2/3 pl-6">
                            <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Market Entry</h3>
                            <p class="text-base font-arial text-justify">
                                A shift towards more affordable housing options or regional areas may attract first home buyers looking for better value.
                            </p>
                        </div>
                    </div>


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
                        <img src="{{asset('assets/images/re1.jpg')}}" alt="Refinancing Trends" class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                        <div class="w-2/3 pl-6">
                            <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Refinancing Trends</h3>
                            <p class="text-base font-arial text-justify">
                                Many existing homeowners may consider refinancing to secure lower interest rates, particularly if rates decrease.
                                Home Equity Utilization: Homeowners may leverage their home equity for renovations or investments, but economic uncertainty could impact their willingness to do so.

                            </p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <img src="{{asset('assets/images/ms1.jpg')}}" alt="Market Stability" class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                        <div class="w-2/3 pl-6">
                            <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Market Stability</h3>
                            <p class="text-base font-arial text-justify">
                                Existing homeowners may benefit from a stable housing market, maintaining property values and encouraging investment in home improvements.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        {{-- Investors Not Involved in Home Ownership --}}
        <section class="mb-16 max-w-6xl mx-auto">
            <h2 class="text-4xl font-semibold mb-6 text-primary font-arial uppercase">Investors Not Involved in Home Ownership</h2>
            <div class="bg-primary p-8 rounded-lg shadow-lg text-white">
                <p class="text-md mb-6 font-arial font-semibold">
                </p>
                <div class="space-y-8">
                    <div class="flex items-start">
                        <img src="{{asset('assets/images/rm1.jpg')}}" alt="Rental Market Dynamics" class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                        <div class="w-2/3 pl-6">
                            <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Rental Market Dynamics</h3>
                            <p class="text-base font-arial text-justify">
                                Investors focusing on rental properties may see opportunities in areas with high rental demand, especially as home ownership becomes less attainable for many.
                            </p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <img src="{{asset('assets/images/d4.jpg')}}" alt="Diversification Strategies" class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                        <div class="w-2/3 pl-6">
                            <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Diversification Strategies</h3>
                            <p class="text-base font-arial text-justify">
                                Investors may diversify their portfolios, exploring alternatives like commercial real estate or real estate investment trusts (REITs) to mitigate risks associated with residential markets.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <img src="{{asset('assets/images/e2.jpg')}}" alt="Economic Influences" class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                        <div class="w-2/3 pl-6">
                            <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Economic Influences</h3>
                            <p class="text-base font-arial text-justify">
                                Economic conditions, including employment rates and inflation, will significantly impact investor confidence and strategies.
                            </p>
                        </div>
                    </div>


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
                    <div class="flex items-start">f
                        <img src="{{asset('assets/images/mv4.jpg')}}" alt="Market Volatility" class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                        <div class="w-2/3 pl-6">
                            <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Market Volatility</h3>
                            <p class="text-base font-arial text-justify">
                                The housing market may experience volatility due to economic factors, interest rates, and government policies, influencing all stakeholders.
                            </p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <img src="{{asset('assets/images/L3.jpg')}}" alt="Long-term Trends" class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                        <div class="w-2/3 pl-6">
                            <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Long-term Trends</h3>
                            <p class="text-base font-arial text-justify">
                                Sustainable growth in the housing market will depend on addressing affordability, increasing supply, and ensuring access to finance for all segments.
                            </p>
                        </div>
                    </div>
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
                        <img src="{{asset('assets/images/activity1.jpg')}}" alt="Event 1" class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                        <div class="w-2/3 pl-6">
                            <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Annual Finance Summit 2024</h3>
                            <p class="text-base font-arial text-justify">
                                Our team participated in the Annual Finance Summit 2024, where industry leaders discussed the future of global markets and investment strategies. It was an insightful event with key takeaways for all attendees.
                            </p>
                        </div>
                    </div>

                    <!-- Activity 2 -->
                    <div class="flex items-start">
                        <img src="{{asset('assets/images/activity2.jpg')}}" alt="Event 2" class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                        <div class="w-2/3 pl-6">
                            <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Quarterly Team Building Retreat</h3>
                            <p class="text-base font-arial text-justify">
                                Our recent team-building retreat brought together members from across the company to collaborate and strategize for the upcoming quarter. The retreat was filled with productive sessions and fun activities.
                            </p>
                        </div>
                    </div>

                    <!-- Activity 3 -->
                    <div class="flex items-start">
                        <img src="{{asset('assets/images/activity3.jpg')}}" alt="Event 3" class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                        <div class="w-2/3 pl-6">
                            <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Charity Fundraising Event</h3>
                            <p class="text-base font-arial text-justify">
                                We recently hosted a charity fundraising event in support of local communities. The event was a great success, raising significant funds for various charitable causes and strengthening our commitment to social responsibility.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <img src="{{asset('assets/images/banking1.jpg')}}" alt="Event 3" class="w-1/3 h-40 object-cover rounded-lg shadow-lg">
                        <div class="w-2/3 pl-6">
                            <h3 class="text-2xl font-semibold mb-2 font-arial text-secondary">Banking Services</h3>
                            <p class="text-base font-arial text-justify">
                                Checking and savings accounts Certificates of deposit (CDs) Personal loans and lines of credit Mortgage lending and refinancing
                            </p>
                        </div>
                    </div>



                </div>
            </div>
        </section>
    </div>
</div>

<script>
    // Listen for the Livewire browser event
    window.addEventListener('updateImageModal', () => {
        alert('Update Image Modal triggered!');
        // Add your custom modal logic here
    });
</script>

