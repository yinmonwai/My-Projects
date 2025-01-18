<div class="w-[90%] mx-auto">
    <div>
        @can('edit-settings')
            <button class="text-white bg-green-600 rounded-md p-2 mx-1 mt-3" type="button" wire:click='createTeamMemberModal'>
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
            </button>
        @endcan
        <h3 class="text-2xl font-bold mt-5 font-arial">Our Team Members</h3>
        <div class="w-14 h-1 bg-secondary my-3"></div>
        <br>
        <div class="grid grid-cols-3 gap-4">
            @foreach ($teamMembers as $member)
                <div class="mt-5">
                    <!-- Team Member Image -->
                    <img src="{{ asset('storage/' . $member->team_member_image_path) }}" alt="Team Member Image"
                        class="w-full h-48 object-cover  mb-4">
                    <h3 class="text-xl font-bold font-arial">{{ $member->team_member_name }}</h3>
                    {{-- <p class="text-base text-gray-600 mb-2">{{ $member->team_member_positions }}</p> --}}

                    <span
                        class="text-primary italic font-bold my-2 inline-block font-arial">{{ $member->team_member_positions }}</span>
                    {{-- <p class="text-base text-gray-700 font-arial mb-4">{{ $member->team_member_description }}</p> --}}
                    <p class="font-arial">
                        {{ $member->team_member_description }}
                    </p>
                    {{-- <div class="flex flex-col gap-2 my-4 text-base text-primary"> --}}
                    <div class="my-5 font-arial">

                        <span class="italic my-2 flex flex-row gap-3 items-center">
                            <span class="text-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                </svg>
                            </span>
                            <span>{{ $member->team_member_phone }}</span>

                        </span>

                        <span class="italic my-2 flex flex-row gap-3 items-center">
                            <span class="text-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                </svg>
                            </span>
                            <span>{{ $member->team_member_mail }}</span>
                        </span>
                    </div>
                    <div class="flex gap-2">
                        @can('edit-settings')
                            <button class="bg-secondary text-white px-2 py-2 rounded shadow-lg hover:bg-opacity-80"
                                wire:click="editTeamMember({{ $member->id }})">
                                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                            </button>
                        @endcan

                        @can('edit-settings')
                            <button class="bg-red-500 text-white px-2 py-2 rounded shadow-lg hover:bg-opacity-80"
                                wire:click="deleteTeamMember({{ $member->id }})">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                </svg>
                            </button>
                        @endcan
                        @if ($confirmDelete)
                            <div class="fixed inset-0 flex items-center justify-center bg-gray-500 bg-opacity-50">
                                <div class="bg-white p-6 rounded-lg shadow-lg">
                                    <h3 class="text-xl font-semibold mb-4">Are you sure you want to delete this team
                                        member?</h3>
                                    <div class="flex justify-between mr-6">
                                        <button wire:click="cancelDeletion"
                                            class="bg-gray-500 text-white  px-4 py-2 rounded">Cancel</button>
                                        <button wire:click="confirmDeletion"
                                            class="bg-red-500 text-white px-4 py-2 rounded">Delete</button>
                                    </div>
                                </div>
                            </div>
                        @endif



                    </div>
                </div>
            @endforeach
        </div>
        <br>
        <!-- Edit Modal -->
        @if ($updateTeamMemberStatus)
            <div class="fixed inset-0 bg-gray-900 bg-opacity-50 flex justify-center items-center z-50 ">
                <div
                    class="bg-white rounded-md shadow-lg  max-w-md max-h-[90%] overflow-y-auto rounded shadow-lg p-6">
                    <!-- Modal Header -->
                    <div class="flex justify-between items-center border-b pb-4">
                        <h2 class="text-xl font-semibold">Edit Team Member</h2>
                    </div>
                    <div class="mt-4">
                        @if ($newTeamMemberImage)
                            <img class="rounded-lg w-full h-36 object-cover"
                                src="{{ $newTeamMemberImage->temporaryUrl() }}" alt="Preview Image" />
                        @elseif ($teamMemberImage)
                            <img class="rounded-lg w-full h-36 object-cover"
                                src="{{ asset('storage/' . $teamMemberImage) }}" alt="Current Image" />
                        @else
                            <img class="rounded-lg w-full h-36 object-cover"
                                src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                        @endif
                        <input type="file" wire:model="newTeamMemberImage"
                            class="w-full mb-4 border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary">
                        Name: <input type="text" wire:model="teamMemberName" placeholder="Name"
                            class="w-full mb-4 border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary">
                        Positions:<input type="text" wire:model="teamMemberPositions" placeholder="Position"
                            class="w-full mb-4 border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary">
                        Phone:<input type="text" wire:model="teamMemberPhone" placeholder="Phone"
                            class="w-full mb-4 border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary">
                        Email:<input type="email" wire:model="teamMemberMail" placeholder="Email"
                            class="w-full mb-4 border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary">
                        Description:<textarea wire:model="teamMemberDescription" placeholder="Description" rows="4"
                            class="w-full mb-4 border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary"></textarea>
                    </div>


                    <div class="mt-6 flex justify-end">
                        <button type="button" wire:click="closeUpdateModal"
                            class="bg-gray-300 px-4 py-2 rounded-lg mr-2">Cancel</button>
                        <button type="button" wire:click="updateTeamMember"
                            class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-primary-dark">Save</button>
                    </div>
                </div>
            </div>
        @endif



        {{-- <div class="relative bg-white rounded-lg shadow">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t">
                <h3 class="text-xl font-semibold text-gray-900">
                    Edit about us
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
                    <div class="w-full">
                        <input class="border border-gray-600 rounded-md focus:border-primary p-2 w-full"
                               type="text" wire:model='title' placeholder="Title"/>
                        <textarea class="border border-gray-600 rounded-md focus:border-primary p-2 mt-3 w-full"
                               type="text" wire:model='description' rows="5" cols="10" placeholder="Description"></textarea>
                    </div>
                </div>
            </div>
            <!-- Modal footer -->
            <div class="flex justify-end items-center p-4 md:p-5 border-t border-gray-200 rounded-b">
                <button class="text-white bg-primary hover:bg-primary focus:ring-4 focus:outline-none focus:ring-primary font-medium rounded-lg text-sm px-5 py-2.5 text-center"
                        type="button" wire:click='save'>Save</button>
            </div>
        </div> --}}


        @if ($showModal)
            {{-- <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                <div class="bg-white p-6 rounded-lg shadow-md w-full max-w-lg"> --}}
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                <div
                    class="bg-white rounded-lg shadow-lg  max-h-[90%] overflow-y-auto rounded shadow-lg p-6">
                    <h2 class="text-2xl font-semibold mb-4">Add New Team Member</h2>
                    <form wire:submit.prevent="saveTeamMember">
                        <div class="mb-4">
                            @if ($teamMemberImage)
                                <img class="rounded-lg w-full h-36 object-cover"
                                    src="{{ $teamMemberImage->temporaryUrl() }}" alt="Preview Image" />
                            @elseif ($teamMemberImage)
                                <img class="rounded-lg w-full h-36 object-cover"
                                    src="{{ asset('storage/' . $teamMemberImage) }}" alt="Current Image" />
                            @else
                                <img class="rounded-lg w-full h-36 object-cover"
                                    src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="Default Image" />
                            @endif
                            <input type="file" wire:model="teamMemberImage"
                                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary">
                            @error('teamMemberImage')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Name -->
                        <div class="mb-4">
                            Name:<input type="text" wire:model="teamMemberName" placeholder="Name"
                                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary">
                            @error('teamMemberName')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Position -->
                        <div class="mb-4">
                            Positions:<input type="text" wire:model="teamMemberPositions" placeholder="Position"
                                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary">
                            @error('teamMemberPositions')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div class="mb-4">
                            Phone:<input type="text" wire:model="teamMemberPhone" placeholder="Phone"
                                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary">
                            @error('teamMemberPhone')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            Email:<input type="email" wire:model="teamMemberMail" placeholder="Email"
                                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary">
                            @error('teamMemberMail')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            Description
                            <textarea wire:model="teamMemberDescription" placeholder="Description" rows="4"
                                class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary"></textarea>
                            @error('teamMemberDescription')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-4 flex justify-end">
                            <button type="submit"
                                class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-primary-dark mr-3">Save</button> 
                            <button type="button" wire:click="closeTeamMemberModal"
                                class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-dark">
                                cancel
                            </button>
                        </div>
                    </form>

                    <!-- Close Modal Button -->
                     {{-- <div class="mt-4 flex justify-end">
                        <button wire:click="$set('showModal', false)"
                            class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400">Close</button>
                    </div>  --}}
                </div>
            </div>
        @endif

    </div>
