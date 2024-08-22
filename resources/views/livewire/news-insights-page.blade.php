<div>
    <div class="w-full h-52 relative">
        {{-- @if ($this->newsinsights()?->main_image_path)
            <img class="w-full h-full object-cover" src="{{ asset('storage/' . $this->aboutus?->main_image_path) }}"
                 alt="image path" />
        @else --}}
            <img class="w-full h-full object-cover" src="{{ asset('assets/images/insights.jpg') }}"
                 alt="default image" />
        {{-- @endif --}}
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
                </div>
            </div>
        </section>
    </div>
</div>
