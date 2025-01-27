<?php
namespace App\Livewire;
use App\Models\Solution;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;
class SolutionsPage extends Component
{
    use WithFileUploads;
    public $createImages;
    public $title1 = '';
    public $des1 = '';
    public $title2 ='';
    public $des2 ='';
    public $title3 ='';
    public $des3 ='';
    public $title4 ='';
    public $des4 ='';
    public $title5 ='';
    public $des5 ='';
    public $SolutionsMainImageUpdateStatus = false;
    public $editModalVisible1 = false;
    public $editModalVisible2 = false;
    public $editModalVisible3 = false;
    public $editModalVisible4 = false;
    public $editModalVisible5 = false;
    #[Computed]
    public function Solutions()
    {
        return Solution::first();
    }
    public function updateImageModal()
    {
        $this->SolutionsMainImageUpdateStatus = true;
    }

    public function closeUpdateImageModal()
    {
        $this->SolutionsMainImageUpdateStatus = false;
    }

    public function updateImage()
    {
        $this->validate([
            // 'createImages' => 'image|max:10240', 
            'createImages' => 'nullable|mimes:jpg|max:10240',

        ]);

        $newPhoto = $this->createImages;

        if ($newPhoto) {
            $solutions = $this->Solutions();
            if (!$solutions) {
                $solutions = Solution::create(); 
            }

            $imagePath = $newPhoto->store('SolutionsImages', 'public');
            if ($solutions->main_image_path) {
                Storage::disk('public')->delete($solutions->main_image_path);
            }
            $solutions->update(['main_image_path' => $imagePath]);

            $this->dispatch('createSuccess'); 
        }
        $this->reset('createImages');
        $this->SolutionsMainImageUpdateStatus = false;
    }
    public function mount()
    {
        $solutions = $this->solutions();
        $this->title1 = $solutions->title_1 ?? '';
        $this->des1 = $solutions->description_1 ?? '';
        $this->title2 =$solutions->title_2 ?? '';
        $this->des2=$solutions->description_2 ?? '';
        $this->title3 =$solutions->title_3 ?? '';
        $this->des3=$solutions->description_3 ?? '';
        $this->title4=$solutions->title_4 ?? '';
        $this->des4=$solutions->description_4 ?? '';
        $this->title5=$solutions->title_5 ?? '';
        $this->des5=$solutions->description_5 ?? '';
    }
    public function openEditModal1()
    {
        $this->editModalVisible1 = true;
    }

    public function closeEditModal1()
    {
        $this->editModalVisible1 = false;
    }

    public function updateTitle1Content()
    {
        $this->validate([
            'title1' => 'required|string|max:255',
            'des1' => 'required|string',
            // 'createImages' => 'nullable|image|max:10240',
            'createImages' => 'nullable|mimes:jpg|max:10240',
        ]);

        $solutions = $this->solutions() ?? Solution::create();

        $solutions->update([
            'title_1' => $this->title1,
            'description_1' => $this->des1,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('SolutionsImages', 'public');
            if ($solutions->title_1_image_path) {
                Storage::disk('public')->delete($solutions->title_1_image_path);
            }
            $solutions->update(['title_1_image_path' => $imagePath]);
        }

        $this->reset(['createImages', 'editModalVisible1']);
        $this->dispatch('contentUpdateSuccess');
    }

    public function openEditModal2()
    {
        $this->editModalVisible2 = true;
    }

    public function closeEditModal2()
    {
        $this->editModalVisible2 = false;
    }

    public function updateTitle2Content()
    {
        $this->validate([
            'title2' => 'required|string|max:255',
            'des2' => 'required|string',
            // 'createImages' => 'nullable|image|max:10240',
            'createImages' => 'nullable|mimes:jpg|max:10240',
        ]);

        $solutions = $this->solutions() ?? Solution::create();

        $solutions->update([
            'title_2' => $this->title2,
            'description_2' => $this->des2,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('SolutionsImages', 'public');
            if ($solutions->title_2_image_path) {
                Storage::disk('public')->delete($solutions->title_2_image_path);
            }
            $solutions->update(['title_2_image_path' => $imagePath]);
        }

        $this->reset(['createImages', 'editModalVisible2']);
        $this->dispatch('contentUpdateSuccess');
    }
    public function openEditModal3()
    {
        $this->editModalVisible3 = true;
    }

    public function closeEditModal3()
    {
        $this->editModalVisible3 = false;
    }

    public function updateTitle3Content()
    {
        $this->validate([
            'title3' => 'required|string|max:255',
            'des3' => 'required|string',
            // 'createImages' => 'nullable|image|max:10240',
            'createImages' => 'nullable|mimes:jpg|max:10240',
        ]);

        $solutions = $this->solutions() ?? Solution::create();

        $solutions->update([
            'title_3' => $this->title3,
            'description_3' => $this->des3,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('SolutionsImages', 'public');
            if ($solutions->title_3_image_path) {
                Storage::disk('public')->delete($solutions->title_3_image_path);
            }
            $solutions->update(['title_3_image_path' => $imagePath]);
        }

        $this->reset(['createImages', 'editModalVisible3']);
        $this->dispatch('contentUpdateSuccess');
    }
    public function openEditModal4()
    {
        $this->editModalVisible4 = true;
    }

    public function closeEditModal4()
    {
        $this->editModalVisible4 = false;
    }

    public function updateTitle4Content()
    {
        $this->validate([
            'title4' => 'required|string|max:255',
            'des4' => 'required|string',
            // 'createImages' => 'nullable|image|max:10240',
            'createImages' => 'nullable|mimes:jpg|max:10240',
        ]);

        $solutions = $this->solutions() ?? Solution::create();

        $solutions->update([
            'title_4' => $this->title4,
            'description_4' => $this->des4,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('SolutionsImages', 'public');
            if ($solutions->title_4_image_path) {
                Storage::disk('public')->delete($solutions->title_4_image_path);
            }
            $solutions->update(['title_4_image_path' => $imagePath]);
        }

        $this->reset(['createImages', 'editModalVisible4']);
        $this->dispatch('contentUpdateSuccess');
    }
    public function openEditModal5()
    {
        $this->editModalVisible5 = true;
    }

    public function closeEditModal5()
    {
        $this->editModalVisible5 = false;
    }

    public function updateTitle5Content()
    {
        $this->validate([
            'title5' => 'required|string|max:255',
            'des5' => 'required|string',
            // 'createImages' => 'nullable|image|max:10240',
            'createImages' => 'nullable|mimes:jpg|max:10240',
        ]);

        $solutions = $this->solutions() ?? Solution::create();
        $solutions->update([
            'title_5' => $this->title5,
            'description_5' => $this->des5,
        ]);
        if ($this->createImages) {
            $imagePath = $this->createImages->store('SolutionsImages', 'public');
            if ($solutions->title_5_image_path) {
                Storage::disk('public')->delete($solutions->title_5_image_path);
            }
            $solutions->update(['title_5_image_path' => $imagePath]);
        }

        $this->reset(['createImages', 'editModalVisible5']);
        $this->dispatch('contentUpdateSuccess');
    }
    public function render()
    {
        return view('livewire.solutions-page', [
            'solutions' => $this->solutions(),
        ]);
    }
}
