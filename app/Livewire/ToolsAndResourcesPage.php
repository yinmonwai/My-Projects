<?php

namespace App\Livewire;



use App\Livewire\SuccessAlert;
use App\Models\ToolResources;
use App\UpdateImage;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class ToolsAndResourcesPage extends Component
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
    public $title6 ='';
    public $des6 ='';
    public $title7 ='';
    public $des7 ='';
    public $title8 ='';
    public $des8 ='';
    public $title9 ='';
    public $des9 ='';
    public $title10 ='';
    public $des10 ='';
    public $title11 ='';
    public $des11 ='';
    public $title12 ='';
    public $des12 ='';
    public $ToolResourcesMainImageUpdateStatus = false;
    public $editModalVisible1 = false;
    public $editModalVisible2 = false;
    public $editModalVisible3 = false;
    public $editModalVisible4 = false;
    public $editModalVisible5 = false;
    public $editModalVisible6 = false;
    public $editModalVisible7 = false;
    public $editModalVisible8 = false;
    public $editModalVisible9 = false;
    public $editModalVisible10 = false;
    public $editModalVisible11 = false;
    public $editModalVisible12 = false;

    #[Computed]
    public function ToolResources()
    {
        return ToolResources::first();
    }
    public function updateImageModal()
    {
        $this->ToolResourcesMainImageUpdateStatus = true;
    }

    public function closeUpdateImageModal()
    {
        $this->ToolResourcesMainImageUpdateStatus = false;
    }

    public function updateImage()
    {
        $this->validate([
            'createImages' => 'image|max:2048', 
        ]);

        $newPhoto = $this->createImages;

        if ($newPhoto) {
            $toolResources = $this->ToolResources();
            if (!$toolResources) {
                $toolResources = ToolResources::create(); 
            }

            $imagePath = $newPhoto->store('ToolResourcesImages', 'public');
            if ($toolResources->main_image_path) {
                Storage::disk('public')->delete($toolResources->main_image_path);
            }
            $toolResources->update(['main_image_path' => $imagePath]);

            $this->dispatch('createSuccess'); 
        }

        $this->reset('createImages');
        $this->ToolResourcesMainImageUpdateStatus = false;
    }
    public function mount()
    {
        $toolResources = $this->ToolResources();
        $this->title1 = $toolResources->title_1 ?? '';
        $this->des1 = $toolResources->description_1 ?? '';
        $this->title2 =$toolResources->title_2 ?? '';
        $this->des2=$toolResources->description_2 ?? '';
        $this->title3 =$toolResources->title_3 ?? '';
        $this->des3=$toolResources->description_3 ?? '';
        $this->title4=$toolResources->title_4 ?? '';
        $this->des4=$toolResources->description_4 ?? '';
        $this->title5=$toolResources->title_5 ?? '';
        $this->des5=$toolResources->description_5 ?? '';
        $this->title6=$toolResources->title_6 ?? '';
        $this->des6=$toolResources->description_6 ?? '';
        $this->title7=$toolResources->title_7 ?? '';
        $this->des7=$toolResources->description_7 ?? '';
        $this->title8=$toolResources->title_8 ?? '';
        $this->des8=$toolResources->description_8 ?? '';
        $this->title9=$toolResources->title_9 ?? '';
        $this->des9=$toolResources->description_9 ?? '';
        $this->title10=$toolResources->title_10 ?? '';
        $this->des10=$toolResources->description_10 ?? '';
        $this->title11=$toolResources->title_11 ?? '';
        $this->des11=$toolResources->description_11 ?? '';
        $this->title12=$toolResources->title_12 ?? '';
        $this->des12=$toolResources->description_12 ?? '';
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
            'createImages' => 'nullable|image|max:2048',
        ]);

        $toolResources = $this->ToolResources() ?? ToolResources::create();

        $toolResources->update([
            'title_1' => $this->title1,
            'description_1' => $this->des1,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('ToolResourcesImages', 'public');
            if ($toolResources->title_1_image_path) {
                Storage::disk('public')->delete($toolResources->title_1_image_path);
            }
            $toolResources->update(['title_1_image_path' => $imagePath]);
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
            'createImages' => 'nullable|image|max:2048',
        ]);

        $toolResources = $this->ToolResources() ?? ToolResources::create();

        $toolResources->update([
            'title_2' => $this->title2,
            'description_2' => $this->des2,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('ToolResourcesImages', 'public');
            if ($toolResources->title_2_image_path) {
                Storage::disk('public')->delete($toolResources->title_2_image_path);
            }
            $toolResources->update(['title_2_image_path' => $imagePath]);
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
            'createImages' => 'nullable|image|max:2048',
        ]);

        $toolResources = $this->ToolResources() ?? ToolResources::create();

        $toolResources->update([
            'title_3' => $this->title3,
            'description_3' => $this->des3,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('ToolResourcesImages', 'public');
            if ($toolResources->title_3_image_path) {
                Storage::disk('public')->delete($toolResources->title_3_image_path);
            }
            $toolResources->update(['title_3_image_path' => $imagePath]);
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
            'createImages' => 'nullable|image|max:2048',
        ]);

        $toolResources = $this->ToolResources() ?? ToolResources::create();

        $toolResources->update([
            'title_4' => $this->title4,
            'description_4' => $this->des4,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('ToolResourcesImages', 'public');
            if ($toolResources->title_4_image_path) {
                Storage::disk('public')->delete($toolResources->title_4_image_path);
            }
            $toolResources->update(['title_4_image_path' => $imagePath]);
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
            'createImages' => 'nullable|image|max:2048',
        ]);

        $toolResources = $this->ToolResources() ?? ToolResources::create();

        $toolResources->update([
            'title_5' => $this->title5,
            'description_5' => $this->des5,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('ToolResourcesImages', 'public');
            if ($toolResources->title_5_image_path) {
                Storage::disk('public')->delete($toolResources->title_5_image_path);
            }
            $toolResources->update(['title_5_image_path' => $imagePath]);
        }

        $this->reset(['createImages', 'editModalVisible5']);
        $this->dispatch('contentUpdateSuccess');
    }
    public function openEditModal6()
    {
        $this->editModalVisible6 = true;
    }

    public function closeEditModal6()
    {
        $this->editModalVisible6 = false;
    }

    public function updateTitle6Content()
    {
        $this->validate([
            'title6' => 'required|string|max:255',
            'des6' => 'required|string',
            'createImages' => 'nullable|image|max:2048',
        ]);

        $toolResources = $this->ToolResources() ?? ToolResources::create();

        $toolResources->update([
            'title_6' => $this->title6,
            'description_6' => $this->des6,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('ToolResourcesImages', 'public');
            if ($toolResources->title_6_image_path) {
                Storage::disk('public')->delete($toolResources->title_6_image_path);
            }
            $toolResources->update(['title_6_image_path' => $imagePath]);
        }

        $this->reset(['createImages', 'editModalVisible6']);
        $this->dispatch('contentUpdateSuccess');
    }
    public function openEditModal7()
    {
        $this->editModalVisible7 = true;
    }

    public function closeEditModal7()
    {
        $this->editModalVisible7 = false;
    }

    public function updateTitle7Content()
    {
        $this->validate([
            'title7' => 'required|string|max:255',
            'des7' => 'required|string',
            'createImages' => 'nullable|image|max:2048',
        ]);

        $toolResources = $this->ToolResources() ?? ToolResources::create();

        $toolResources->update([
            'title_7' => $this->title7,
            'description_7' => $this->des7,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('ToolResourcesImages', 'public');
            if ($toolResources->title_7_image_path) {
                Storage::disk('public')->delete($toolResources->title_7_image_path);
            }
            $toolResources->update(['title_7_image_path' => $imagePath]);
        }

        $this->reset(['createImages', 'editModalVisible7']);
        $this->dispatch('contentUpdateSuccess');
    }
    public function openEditModal8()
    {
        $this->editModalVisible8 = true;
    }

    public function closeEditModal8()
    {
        $this->editModalVisible8 = false;
    }

    public function updateTitle8Content()
    {
        $this->validate([
            'title8' => 'required|string|max:255',
            'des8' => 'required|string',
            'createImages' => 'nullable|image|max:2048',
        ]);

        $toolResources = $this->ToolResources() ?? ToolResources::create();

        $toolResources->update([
            'title_8' => $this->title8,
            'description_8' => $this->des8,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('ToolResourcesImages', 'public');
            if ($toolResources->title_8_image_path) {
                Storage::disk('public')->delete($toolResources->title_8_image_path);
            }
            $toolResources->update(['title_8_image_path' => $imagePath]);
        }

        $this->reset(['createImages', 'editModalVisible8']);
        $this->dispatch('contentUpdateSuccess');
    }
    public function openEditModal9()
    {
        $this->editModalVisible9 = true;
    }

    public function closeEditModal9()
    {
        $this->editModalVisible9 = false;
    }

    public function updateTitle9Content()
    {
        $this->validate([
            'title9' => 'required|string|max:255',
            'des9' => 'required|string',
            'createImages' => 'nullable|image|max:2048',
        ]);

        $toolResources = $this->ToolResources() ?? ToolResources::create();

        $toolResources->update([
            'title_9' => $this->title9,
            'description_9' => $this->des9,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('ToolResourcesImages', 'public');
            if ($toolResources->title_9_image_path) {
                Storage::disk('public')->delete($toolResources->title_9_image_path);
            }
            $toolResources->update(['title_9_image_path' => $imagePath]);
        }

        $this->reset(['createImages', 'editModalVisible9']);
        $this->dispatch('contentUpdateSuccess');
    }
    public function openEditModal10()
    {
        $this->editModalVisible10 = true;
    }

    public function closeEditModal10()
    {
        $this->editModalVisible10 = false;
    }

    public function updateTitle10Content()
    {
        $this->validate([
            'title10' => 'required|string|max:255',
            'des10' => 'required|string',
            'createImages' => 'nullable|image|max:2048',
        ]);

        $toolResources = $this->ToolResources() ?? ToolResources::create();

        $toolResources->update([
            'title_10' => $this->title10,
            'description_10' => $this->des10,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('ToolResourcesImages', 'public');
            if ($toolResources->title_10_image_path) {
                Storage::disk('public')->delete($toolResources->title_10_image_path);
            }
            $toolResources->update(['title_10_image_path' => $imagePath]);
        }

        $this->reset(['createImages', 'editModalVisible10']);
        $this->dispatch('contentUpdateSuccess');
    }
    public function openEditModal11()
    {
        $this->editModalVisible11 = true;
    }

    public function closeEditModal11()
    {
        $this->editModalVisible11 = false;
    }

    public function updateTitle11Content()
    {
        $this->validate([
            'title11' => 'required|string|max:255',
            'des11' => 'required|string',
            'createImages' => 'nullable|image|max:2048',
        ]);

        $toolResources = $this->ToolResources() ?? ToolResources::create();

        $toolResources->update([
            'title_11' => $this->title11,
            'description_11' => $this->des11,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('ToolResourcesImages', 'public');
            if ($toolResources->title_11_image_path) {
                Storage::disk('public')->delete($toolResources->title_11_image_path);
            }
            $toolResources->update(['title_11_image_path' => $imagePath]);
        }

        $this->reset(['createImages', 'editModalVisible11']);
        $this->dispatch('contentUpdateSuccess');
    }
    public function openEditModal12()
    {
        $this->editModalVisible12 = true;
    }

    public function closeEditModal12()
    {
        $this->editModalVisible12 = false;
    }

    public function updateTitle12Content()
    {
        $this->validate([
            'title12' => 'required|string|max:255',
            'des12' => 'required|string',
            'createImages' => 'nullable|image|max:2048',
        ]);

        $toolResources = $this->ToolResources() ?? ToolResources::create();

        $toolResources->update([
            'title_12' => $this->title12,
            'description_12' => $this->des12,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('ToolResourcesImages', 'public');
            if ($toolResources->title_12_image_path) {
                Storage::disk('public')->delete($toolResources->title_12_image_path);
            }
            $toolResources->update(['title_12_image_path' => $imagePath]);
        }

        $this->reset(['createImages', 'editModalVisible12']);
        $this->dispatch('contentUpdateSuccess');
    }

    public function render()
    {
        return view('livewire.tools-and-resources-page', [
            'toolResources' => $this->toolResources(),
        ]);
    }
}
