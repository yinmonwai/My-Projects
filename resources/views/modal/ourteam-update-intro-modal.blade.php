
{{-- @if ($updateOurTeamIntroStatus)
    <div class="overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 max-h-full bg-[rgba(0,0,0,0.4)]"
         aria-hidden="true" tabindex="-1">
        <div class="relative p-4 w-full max-w-lg max-h-full left-1/2 -translate-x-1/2">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t">
                    <h3 class="text-xl font-semibold text-gray-900">
                        Edit our team Member
                    </h3>
                    <button class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                            type="button" wire:click='closeUpdateOurTeamIntroModal'>
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                             viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <!-- Modal body -->
                <div class="px-5">
                    <div class="mt-5">
                        <livewire:success-alert />
                    </div>
                    <div class=" flex justify-center">
                        <div class=" flex justify-center">
                            <div class=" relative">
                                 @if (isset($createTeamMemberImages))
                                    <img class="rounded-lg w-1/2 mx-auto h-full"
                                         src="{{ $createTeamMemberImages->temporaryUrl() }}" alt="preview image" />
                                @else
                                    <img class="rounded-lg w-1/2 mx-auto h-full"
                                         src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="default image" />
                                @endif
                                <div
                                     class="w-10 h-10 bg-primary rounded-full border-3 border-white absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 flex justify-center items-center text-white z-10">
                                    <label for="updateFile">
                                        <svg class="w-5 h-5 cursor-pointer" xmlns="http://www.w3.org/2000/svg"
                                             fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                             stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                        </svg>
                                    </label>
                                    <input class="hidden" id="updateFile" type="file"
                                           wire:model='createTeamMemberImages' accept="image/*"
                                           wire:change='choosePhoto' />
                                </div>
                                <div
                                     class="absolute left-1/2 -translate-x-1/2 top-0  w-1/2 mx-auto h-full bg-black opacity-50 rounded-lg">
                                </div>
                            </div> 

                           
                        </div>
                    </div>
                    <input class="border border-gray-600 rounded-md focus:border-primary p-2 w-full mt-3" type="text"
                           wire:model='teamMemberName' placeholder="Team member name">
                    <input class="border border-gray-600 rounded-md focus:border-primary p-2 w-full mt-3" type="text"
                           wire:model='teamMemberPositions' placeholder="Team member positions">
                    <input class="border border-gray-600 rounded-md focus:border-primary p-2 w-full mt-3" type="text"
                           wire:model='teamMemberPhone' placeholder="Team member phone">
                    <input class="border border-gray-600 rounded-md focus:border-primary p-2 w-full mt-3" type="text"
                           wire:model='teamMemberMail' placeholder="Team member mail">
                    <textarea class="border border-gray-600 rounded-md focus:border-primary p-2 w-full mt-3" type="text"
                              wire:model='teamMemberDesc' placeholder="Team member description" rows="5" cols="10"></textarea>
                </div>
                <!-- Modal footer -->
                <div class="flex justify-end items-center p-4 md:p-5 border-t border-gray-200 rounded-b">
                    <button class="text-white bg-primary hover:bg-primary focus:ring-4 focus:outline-none focus:ring-primary font-medium rounded-lg text-sm px-5 py-2.5 text-center"
                            type="button" wire:click='updateCeoDetail'>Save</button>
                </div>
            </div>
        </div>
    </div>
@endif   --}}




















 {{-- @if ($updateTeamMemberStatus)
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50 flex justify-center items-center">
            <div class="bg-white p-6 rounded-lg w-1/3">
                <h3 class="text-lg font-bold mb-4">Edit Team Member</h3>

                <form wire:submit.prevent="updateTeamMember">
                    @csrf
                    <div>
                        <div class="mt-4">
                            <label class="block">Image</label>
                           

                            @if ($teamMemberImage)
                        <img src="{{ asset('storage/' .$teamMemberImage ) }}"
                            alt="Current Image"
                            class="w-1/2 rounded-lg mr-8 shadow-lg">
                   
                       
                    @endif
                            <input type="file" wire:model="newTeamMemberImage" class="w-full border rounded px-2 py-1" />
                        </div>
                        <label class="block">Name</label>
                        <input type="text" wire:model="teamMemberName" class="w-full border rounded px-2 py-1" />
                    </div>

                    <div class="mt-4">
                        <label class="block">Position</label>
                        <input type="text" wire:model="teamMemberPositions" class="w-full border rounded px-2 py-1" />
                    </div>

                    <div class="mt-4">
                        <label class="block">Description</label>
                        <textarea wire:model="teamMemberDesc" class="w-full border rounded px-2 py-1"></textarea>
                    </div>

                    <div class="mt-4">
                        <label class="block">Phone</label>
                        <input type="text" wire:model="teamMemberPhone" class="w-full border rounded px-2 py-1" />
                    </div>

                    <div class="mt-4">
                        <label class="block">Email</label>
                        <input type="email" wire:model="teamMemberMail" class="w-full border rounded px-2 py-1" />
                    </div>
                    <div class="flex justify-end mt-6">
                        <button wire:click="closeUpdateModal" type="button" class="bg-gray-300 px-4 py-2 rounded mr-2">
                            Cancel
                        </button>
                       
                        <button class="text-white bg-primary hover:bg-primary focus:ring-4 focus:outline-none focus:ring-primary font-medium rounded-lg text-sm px-5 py-2.5 text-center" type="button" wire:click='updateTeamMember'>Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endif    --}}

    {{-- @if ($updateTeamMemberStatus)
<div class="fixed inset-0 bg-gray-900 bg-opacity-50 flex justify-center items-center z-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">
        <!-- Modal Header -->
        <div class="flex justify-between items-center border-b pb-4">
            <h2 class="text-lg font-semibold">Edit Team Member</h2>
            <button type="button" wire:click="closeUpdateModal" class="text-gray-500 hover:text-gray-800">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M6 4.293a1 1 0 011.414 0L10 6.879l2.586-2.586a1 1 0 111.414 1.414L11.414 8.293l2.586 2.586a1 1 0 01-1.414 1.414L10 9.707l-2.586 2.586a1 1 0 01-1.414-1.414L8.586 8.293 6 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>
        <!-- Modal Body -->
        <div class="mt-4">
            @if ($teamMemberImage)
            <img src="{{ asset('storage/' . $teamMemberImage) }}" alt="Team Member Image" class="w-32 h-32 rounded-lg mx-auto shadow-lg mb-4">
            @endif
            <input type="file" wire:model="newTeamMemberImage" class="w-full mb-4 border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary">
            <input type="text" wire:model="teamMemberName" placeholder="Name" class="w-full mb-4 border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary">
            <input type="text" wire:model="teamMemberPositions" placeholder="Position" class="w-full mb-4 border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary">
            <input type="text" wire:model="teamMemberPhone" placeholder="Phone" class="w-full mb-4 border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary">
            <input type="email" wire:model="teamMemberMail" placeholder="Email" class="w-full mb-4 border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary">
            <textarea wire:model="teamMemberDesc" placeholder="Description" rows="4" class="w-full mb-4 border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary"></textarea>
        </div>
        <!-- Modal Footer -->
        <div class="mt-6 flex justify-end">
            <button type="button" wire:click="closeUpdateModal" class="bg-gray-300 px-4 py-2 rounded-lg mr-2">Cancel</button>
            <button type="button" wire:click="updateTeamMember" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-primary-dark">Save</button>
        </div>
    </div>
</div>
@endif --}}

@if ($updateTeamMemberStatus)
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50 flex justify-center items-center z-50">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">
                <!-- Modal Header -->
                <div class="flex justify-between items-center border-b pb-4">
                    <h2 class="text-lg font-semibold">Edit Team Member</h2>
                    <button type="button" wire:click="closeUpdateModal" class="text-gray-500 hover:text-gray-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M6 4.293a1 1 0 011.414 0L10 6.879l2.586-2.586a1 1 0 111.414 1.414L11.414 8.293l2.586 2.586a1 1 0 01-1.414 1.414L10 9.707l-2.586 2.586a1 1 0 01-1.414-1.414L8.586 8.293 6 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="mt-4">
                        <img src="{{ asset('storage/' . $teamMemberImage) }}" alt="Team Member Image" class="w-32 h-32 rounded-lg mx-auto shadow-lg mb-4">


                     
                    <input type="file" wire:model="newTeamMemberImage" class="w-full mb-4 border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary">
                    <input type="text" wire:model="teamMemberName" placeholder="Name" class="w-full mb-4 border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary">
                    <input type="text" wire:model="teamMemberPositions" placeholder="Position" class="w-full mb-4 border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary">
                    <input type="text" wire:model="teamMemberPhone" placeholder="Phone" class="w-full mb-4 border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary">
                    <input type="email" wire:model="teamMemberMail" placeholder="Email" class="w-full mb-4 border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary">
                    <textarea wire:model="teamMemberDescription" placeholder="Description" rows="4" class="w-full mb-4 border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-primary"></textarea>
                </div>

                <!-- Modal Footer -->
                <div class="mt-6 flex justify-end">
                    <button type="button" wire:click="closeUpdateModal" class="bg-gray-300 px-4 py-2 rounded-lg mr-2">Cancel</button>
                    <button type="button" wire:click="updateTeamMember" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-primary-dark">Save</button>
                </div>
            </div>
        </div>
    @endif
</div>















    













<!-- Main modal -->
{{-- @if ($updateOurTeamIntroStatus)
    <div class="overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 max-h-full bg-[rgba(0,0,0,0.4)]"
         aria-hidden="true" tabindex="-1">
        <div class="relative p-4 w-full max-w-2xl max-h-full left-1/2 -translate-x-1/2">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t">
                    <h3 class="text-xl font-semibold text-gray-900">
                        Edit Our Team Member
                    </h3>
                   
                </div>
                <!-- Modal body -->
                <div class="px-10 py-5">
                    <div class="mt-5">
                        <livewire:success-alert />
                    </div>
                    <div class="py-5 flex justify-center">
                        <div class=" relative">
                             @if ($this->ourTeam()->ceo_image_path && isset($ceoImages))
                                <img class="rounded-lg w-1/2 mx-auto h-full" src="{{ $ceoImages->temporaryUrl() }}"
                                     alt="preview image" />
                            @else
                                @if ($this->ourTeam()->ceo_image_path)
                                    <img class="rounded-lg w-1/2 mx-auto h-full" src="{{ asset('storage/' . $this->ourTeam()->ceo_image_path) }}"
                                         alt="ceo image" />
                                @else
                                    <img class="rounded-lg w-1/2 mx-auto h-full"
                                         src="{{ asset('defaultImage/defaultImage.jpg') }}" alt="default image" />
                                @endif
                            @endif 
                                <div
                                     class="w-10 h-10 bg-primary rounded-full border-3 border-white absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 flex justify-center items-center text-white z-10">
                                    <label for="createHistoryFile">
                                        <svg class="w-5 h-5 cursor-pointer" xmlns="http://www.w3.org/2000/svg"
                                             fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                             stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                        </svg>
                                    </label>
                                    <input class="hidden" id="createHistoryFile" type="file"
                                           wire:model='ceoImages' accept="image/*" wire:change='choosePhoto' />
                                </div>
                                <div
                                     class="absolute left-1/2 -translate-x-1/2 top-0  w-1/2 mx-auto h-full bg-black opacity-50 rounded-lg">
                                </div>
                        </div>
                    </div>
                    <input class="border border-gray-600 rounded-md focus:border-primary p-2 w-full mt-3"
                              type="text" wire:model='ceoName' placeholder="Ceo name" />
                    <input class="border border-gray-600 rounded-md focus:border-primary p-2 w-full mt-3"
                              type="text" wire:model='quote' placeholder="Quote" />
                    <textarea class="border border-gray-600 rounded-md focus:border-primary p-2 w-full mt-3"
                              type="text" wire:model='ceoDescription' placeholder="Ceo description" rows="5"
                              cols="10"></textarea>
                </div>
                <!-- Modal footer -->
                <div class="flex justify-end items-center p-4 md:p-5 border-t border-gray-200 rounded-b">
                    <button class="text-white bg-primary hover:bg-primary focus:ring-4 focus:outline-none focus:ring-primary font-medium rounded-lg text-sm px-5 py-2.5 text-center" type="button" wire:click='updateCeoDetail'>Save</button>
                </div>
            </div>
        </div>
    </div>
@endif --}}
