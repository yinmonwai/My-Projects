<?php

namespace App\Livewire\Pages;
use App\Livewire\SuccessAlert;
use App\Models\OurTeam;
use App\Models\OurTeamMember;
use App\UpdateImage;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Features\SupportPagination\WithoutUrlPagination;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class OurTeamPage extends Component
{
    use WithFileUploads;
    public $teamMembers = [];
    public $teamMemberImage, $teamMemberName, $teamMemberPositions, $teamMemberDescription, $teamMemberPhone, $teamMemberMail;
    public $editMode = false;
    public $editTeamMemberId;
    public $newTeamMemberImage;
    public $updateTeamMemberStatus = false;
    public $showModal = false;
    public $confirmDelete = false;
    public $memberToDelete = null;
    protected $rules = [
        'teamMemberName' => 'required|string|max:255',
        'teamMemberPositions' => 'required|string|max:255',
        'teamMemberDescription' => 'required|string',
        'teamMemberPhone' => 'required|string|max:15',
        'teamMemberMail' => 'required|email|max:255',
        'newTeamMemberImage' => 'nullable|image|max:2048',
    ];

    public function mount()
    {
        $this->teamMembers = OurTeamMember::all();
    }
    public function createTeamMemberModal()
    {
        $this->showModal = true;
    }
    public function closeTeamMemberModal()
    {
        $this->showModal = false;
    }
    public function saveTeamMember()
{
    $this->validate();
    $imagePath = null;
    if ($this->teamMemberImage) {
        $imagePath = $this->teamMemberImage->storeAs('team_members', $this->teamMemberImage->getClientOriginalName(), 'public');
    }
    OurTeamMember::create([
        'team_member_name' => $this->teamMemberName,
        'team_member_positions' => $this->teamMemberPositions,
        'team_member_description' => $this->teamMemberDescription,
        'team_member_phone' => $this->teamMemberPhone,
        'team_member_mail' => $this->teamMemberMail,
        'team_member_image_path' => $imagePath,
    ]);
    $this->resetFields();
    session()->flash('message', 'Team Member added successfully.');
    $this->showModal = false;
}

public function editTeamMember($id)
{
    $member = OurTeamMember::findOrFail($id);

    $this->editTeamMemberId = $member->id;
    $this->teamMemberName = $member->team_member_name;
    $this->teamMemberPositions = $member->team_member_positions;
    $this->teamMemberDescription = $member->team_member_description;
    $this->teamMemberPhone = $member->team_member_phone;
    $this->teamMemberMail = $member->team_member_mail;
    $this->teamMemberImage = $member->team_member_image_path;

    $this->editMode = true;
    $this->updateTeamMemberStatus = true;
}

public function closeUpdateModal()
{
    $this->resetFields();
    $this->updateTeamMemberStatus = false;
}

public function updateTeamMember()
{
    // $this->validate();

    $member = OurTeamMember::findOrFail($this->editTeamMemberId);
    if ($this->newTeamMemberImage) {
        $imagePath = $this->newTeamMemberImage->storeAs('team_members', $this->newTeamMemberImage->getClientOriginalName(), 'public');
        if ($member->team_member_image_path && \Illuminate\Support\Facades\Storage::exists('public/' . $member->team_member_image_path)) {
            \Illuminate\Support\Facades\Storage::delete('public/' . $member->team_member_image_path);
        }
        $member->team_member_image_path = $imagePath;
    }
    $member->update([
        'team_member_name' => $this->teamMemberName,
        'team_member_positions' => $this->teamMemberPositions,
        'team_member_description' => $this->teamMemberDescription,
        'team_member_phone' => $this->teamMemberPhone,
        'team_member_mail' => $this->teamMemberMail,
    ]);

    $this->resetFields();
    $this->mount(); 
    $this->updateTeamMemberStatus = false;

    session()->flash('message', 'Team Member updated successfully.');
}

public function resetFields()
{
    $this->reset([
        'teamMemberImage', 'teamMemberName', 'teamMemberPositions',
        'teamMemberDescription', 'teamMemberPhone', 'teamMemberMail',
        'editMode', 'editTeamMemberId', 'newTeamMemberImage', 'updateTeamMemberStatus',
    ]);
}
    public function deleteTeamMember($memberId)
    {
        $this->memberToDelete = $memberId;
        $this->confirmDelete = true;
    }
    public function confirmDeletion()
    {
        $member = OurTeamMember::findOrFail($this->memberToDelete);
        if ($member->team_member_image_path && Storage::exists($member->team_member_image_path)) {
            Storage::delete($member->team_member_image_path);
        }
        $member->delete();
        $this->confirmDelete = false;
        $this->mount();  
        session()->flash('message', 'Team member deleted successfully.');
    }
    public function cancelDeletion()
    {
        $this->confirmDelete = false;  
    }
    public function render()
    {
        return view('livewire.pages.our-team-page');
    }

}

