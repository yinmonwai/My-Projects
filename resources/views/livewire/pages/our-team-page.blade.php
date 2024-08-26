<div>
    {{-- <div class="w-full h-52 relative">
        @if ($this->ourTeam()?->main_image_path)
            <img class="w-full h-full object-cover" src="{{ asset('storage/' . $this->ourTeam()?->main_image_path) }}"
                 alt="image path" />
        @else
            <img class="w-full h-full object-cover" src="{{ asset('defaultImage/defaultImage.jpg') }}"
                 alt="default image" />
        @endif
        <div class="absolute left-0 top-0 bg-black opacity-50 w-full h-full"></div>
        <div class="absolute left-1/2 top-1/2  z-10 -translate-x-1/2 -translate-y-1/2">
            <h1 class="text-2xl text-white font-bold italic">Our Team</h1>
        </div>
        <div class="absolute right-16 top-5 z-30 text-white">
            @can('edit-settings')
                <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button" wire:click='ourTeamModal'>
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                </button>
            @endcan
        </div>
    </div> --}}

    <div class="w-[90%] mx-auto">
        <div class="w-full flex justify-end">
            @can('edit-settings')
                <button class="text-white bg-secondary rounded-md p-2 mx-1 mt-3" type="button"
                        wire:click='updateOurTeamIntroModal'>
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                </button>
            @endcan
        </div>
        {{-- <div class="w-full flex  my-10">
            <div class="w-1/2 flex justify-end relative">
                @if ($this->ourTeam()->ceo_image_path)
                    <img src="{{ asset('storage/' . $this->ourTeam()->ceo_image_path) }}" alt="ceo image" />
                @else
                    <img src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="default image">
                @endif
                <div class="bg-secondary px-5 py-3 rounded-lg absolute left-0 bottom-0">
                    <span class="text-2xl text-white bold font-arial">Head Of Operation</span>
                </div>
            </div>
            <div class="w-1/2 ms-20 mt-20">
                <h1 class="my-3 font-bold text-2xl font-arial">
                    {{ $this->ourTeam()->ceo_name ? $this->ourTeam()->ceo_name : 'Ceo name is not added' }}</h1>
                <span class="font-bold italic text-primary mt-8 block">Head Of Operation</span>
                <p class="my-3 font-arial">
                    {{ $this->ourTeam()->ceo_description ? $this->ourTeam()->ceo_description : 'Ceo description is not added' }}
                </p>
                <div class="w-full bg-gray-400 p-10 relative mt-10">
                    <p class="italic text-sm text-gray-700 font-arial">{{ $this->ourTeam()->quote ? $this->ourTeam()->quote : '...' }}</p>
                    <div class="w-3 h-full bg-secondary absolute left-0 top-0">
                    </div>
                </div>
            </div>

        </div> --}}
    </div>

    <div class="w-[90%] mx-auto">
        <div class="flex w-full justify-end">
            @can('edit-settings')
                <button class="text-white bg-green-600 rounded-md p-2 mx-1 mt-3" type="button"
                        wire:click='createTeamMemberModal'>
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </button>
            @endcan
        </div>

        <h3 class="text-2xl font-bold mt-5 font-arial">Our Team Members</h3>
        <div class="w-14 h-1 bg-secondary my-3"></div>

        <div class="grid grid-cols-3 gap-4">
            @forelse ($this->ourTeamMembers() as $member)
                <div>
                    <img class=" " src="{{ asset('storage/' . $member->team_member_image_path) }}"
                         alt="team member image path" />

                    <div class="mt-5">
                        <h3 class="text-xl font-bold font-arial">{{ $member->team_member_name }}</h3>
                        <span
                              class="text-primary italic font-bold my-2 inline-block font-arial">{{ $member->team_member_positions }}</span>
                        <p class="font-arial">
                            {{ $member->team_member_description }}
                        </p>

                        <div class="my-5 font-arial">
                            <span class="italic my-2 flex flex-row gap-3 items-center">
                                <span class="text-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                    </svg>
                                </span>
                               <span>{{ $member->team_member_phone }}</span>
                            </span>
                            <span class="italic my-2 flex flex-row gap-3 items-center">
                                <span class="text-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                    </svg>
                                </span>
                                <span>{{ $member->team_member_mail }}</span>
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <span class="text-xl py-5 block font-arial">Team Member is not added.</span>
            @endforelse
        </div>

        <div class="w-full my-5">
            {{ $this->ourTeamMembers()->links(data: ['scrollTo' => false]) }}
        </div>
    </div>

    {{-- modal area --}}
    @include('modal.ourTeam-update-image-modal')
    @include('modal.ourteam-update-intro-modal')
    @include('modal.ourteam-create-member-modal')
</div>
