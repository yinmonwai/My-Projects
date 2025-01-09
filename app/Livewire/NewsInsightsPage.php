<?php
namespace App\Livewire;
use App\Models\NewInsight;
use App\Livewire\SuccessAlert;
use App\Models\ContactForm;
use App\Models\Contactus;
use App\Models\HomeCompanyContactInfo;
use App\UpdateImage;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;
class NewsInsightsPage extends Component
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
    public $title13 ='';
    public $des13 ='';
    public $title14 ='';
    public $des14 ='';
    public $title15 ='';
    public $des15 ='';
    public $title16 ='';
    public $des16 ='';
    public $title17 ='';
    public $des17 ='';
    public $NewInsightsMainImageUpdateStatus = false;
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
    public $editModalVisible13 = false;
    public $editModalVisible14 = false;
    public $editModalVisible15 = false;
    public $editModalVisible16 = false;
    public $editModalVisible17 = false;
    #[Computed]
    public function NewInsights()
    {
        return NewInsight::first();
    }
    public function choosePhoto()
    {
      
    }
    public function updateImageModal()
    {
        $this->NewInsightsMainImageUpdateStatus = true;
    }

    public function closeUpdateImageModal()
    {
        $this->NewInsightsMainImageUpdateStatus = false;
    }

    public function updateImage()
    {
        $this->validate([
            'createImages' => 'image|max:2048', 
        ]);

        $newPhoto = $this->createImages;

        if ($newPhoto) {
            $newInsights = $this->NewInsights();
            if (!$newInsights) {
                $newInsights = NewInsight::create(); 
            }

            $imagePath = $newPhoto->store('NewInsightsImages', 'public');
            if ($newInsights->main_image_path) {
                Storage::disk('public')->delete($newInsights->main_image_path);
            }
            $newInsights->update(['main_image_path' => $imagePath]);

            $this->dispatch('createSuccess'); 
        }
        $this->reset('createImages');
        $this->NewInsightsMainImageUpdateStatus = false;
    }
    public function mount()
    {
        $newInsights = $this->NewInsights();
        $this->title1 = $newInsights->title_1 ?? '';
        $this->des1 = $newInsights->description_1 ?? '';
        $this->title2 =$newInsights->title_2 ?? '';
        $this->des2=$newInsights->description_2 ?? '';
        $this->title3 =$newInsights->title_3 ?? '';
        $this->des3=$newInsights->description_3 ?? '';
        $this->title4=$newInsights->title_4 ?? '';
        $this->des4=$newInsights->description_4 ?? '';
        $this->title5=$newInsights->title_5 ?? '';
        $this->des5=$newInsights->description_5 ?? '';
        $this->title6=$newInsights->title_6 ?? '';
        $this->des6=$newInsights->description_6 ?? '';
        $this->title7=$newInsights->title_7 ?? '';
        $this->des7=$newInsights->description_7 ?? '';
        $this->title8=$newInsights->title_8 ?? '';
        $this->des8=$newInsights->description_8 ?? '';
        $this->title9=$newInsights->title_9 ?? '';
        $this->des9=$newInsights->description_9 ?? '';
        $this->title10=$newInsights->title_10 ?? '';
        $this->des10=$newInsights->description_10 ?? '';
        $this->title11=$newInsights->title_11 ?? '';
        $this->des11=$newInsights->description_11 ?? '';
        $this->title12=$newInsights->title_12 ?? '';
        $this->des12=$newInsights->description_12 ?? '';
        $this->title13=$newInsights->title_13 ?? '';
        $this->des13=$newInsights->description_13 ?? '';
        $this->title14=$newInsights->title_14 ?? '';
        $this->des14=$newInsights->description_14 ?? '';
        $this->title15=$newInsights->title_15 ?? '';
        $this->des15=$newInsights->description_15 ?? '';
        $this->title16=$newInsights->title_16 ?? '';
        $this->des16=$newInsights->description_16 ?? '';
        $this->title17=$newInsights->title_17 ?? '';
        $this->des17=$newInsights->description_17 ?? '';
       
       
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

        $newInsights = $this->NewInsights() ?? NewInsight::create();

        $newInsights->update([
            'title_1' => $this->title1,
            'description_1' => $this->des1,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('NewInsightsImages', 'public');
            if ($newInsights->title_1_image_path) {
                Storage::disk('public')->delete($newInsights->title_1_image_path);
            }
            $newInsights->update(['title_1_image_path' => $imagePath]);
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

        $newInsights = $this->NewInsights() ?? NewInsight::create();

        $newInsights->update([
            'title_2' => $this->title2,
            'description_2' => $this->des2,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('NewInsightsImages', 'public');
            if ($newInsights->title_2_image_path) {
                Storage::disk('public')->delete($newInsights->title_2_image_path);
            }
            $newInsights->update(['title_2_image_path' => $imagePath]);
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

        $newInsights = $this->NewInsights() ?? NewInsight::create();

        $newInsights->update([
            'title_3' => $this->title3,
            'description_3' => $this->des3,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('NewInsightsImages', 'public');
            if ($newInsights->title_3_image_path) {
                Storage::disk('public')->delete($newInsights->title_3_image_path);
            }
            $newInsights->update(['title_3_image_path' => $imagePath]);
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

        $newInsights = $this->NewInsights() ?? NewInsight::create();

        $newInsights->update([
            'title_4' => $this->title4,
            'description_4' => $this->des4,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('NewInsightsImages', 'public');
            if ($newInsights->title_4_image_path) {
                Storage::disk('public')->delete($newInsights->title_4_image_path);
            }
            $newInsights->update(['title_4_image_path' => $imagePath]);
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

        $newInsights = $this->NewInsights() ?? NewInsight::create();

        $newInsights->update([
            'title_5' => $this->title5,
            'description_5' => $this->des5,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('NewInsightsImages', 'public');
            if ($newInsights->title_5_image_path) {
                Storage::disk('public')->delete($newInsights->title_5_image_path);
            }
            $newInsights->update(['title_5_image_path' => $imagePath]);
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

        $newInsights = $this->NewInsights() ?? NewInsight::create();

        $newInsights->update([
            'title_6' => $this->title6,
            'description_6' => $this->des6,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('NewInsightsImages', 'public');
            if ($newInsights->title_6_image_path) {
                Storage::disk('public')->delete($newInsights->title_6_image_path);
            }
            $newInsights->update(['title_6_image_path' => $imagePath]);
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

        $newInsights = $this->NewInsights() ?? NewInsight::create();

        $newInsights->update([
            'title_7' => $this->title7,
            'description_7' => $this->des7,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('NewInsightsImages', 'public');
            if ($newInsights->title_7_image_path) {
                Storage::disk('public')->delete($newInsights->title_7_image_path);
            }
            $newInsights->update(['title_7_image_path' => $imagePath]);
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

        $newInsights = $this->NewInsights() ?? NewInsight::create();

        $newInsights->update([
            'title_8' => $this->title8,
            'description_8' => $this->des8,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('NewInsightsImages', 'public');
            if ($newInsights->title_8_image_path) {
                Storage::disk('public')->delete($newInsights->title_8_image_path);
            }
            $newInsights->update(['title_8_image_path' => $imagePath]);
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

        $newInsights = $this->NewInsights() ?? NewInsight::create();

        $newInsights->update([
            'title_9' => $this->title9,
            'description_9' => $this->des9,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('NewInsightsImages', 'public');
            if ($newInsights->title_9_image_path) {
                Storage::disk('public')->delete($newInsights->title_9_image_path);
            }
            $newInsights->update(['title_9_image_path' => $imagePath]);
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

        $newInsights = $this->NewInsights() ?? NewInsight::create();

        $newInsights->update([
            'title_10' => $this->title10,
            'description_10' => $this->des10,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('NewInsightsImages', 'public');
            if ($newInsights->title_10_image_path) {
                Storage::disk('public')->delete($newInsights->title_10_image_path);
            }
            $newInsights->update(['title_10_image_path' => $imagePath]);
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

        $newInsights = $this->NewInsights() ?? NewInsight::create();

        $newInsights->update([
            'title_11' => $this->title11,
            'description_11' => $this->des11,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('NewInsightsImages', 'public');
            if ($newInsights->title_11_image_path) {
                Storage::disk('public')->delete($newInsights->title_11_image_path);
            }
            $newInsights->update(['title_11_image_path' => $imagePath]);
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

        $newInsights = $this->NewInsights() ?? NewInsight::create();

        $newInsights->update([
            'title_12' => $this->title12,
            'description_12' => $this->des12,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('NewInsightsImages', 'public');
            if ($newInsights->title_12_image_path) {
                Storage::disk('public')->delete($newInsights->title_12_image_path);
            }
            $newInsights->update(['title_12_image_path' => $imagePath]);
        }

        $this->reset(['createImages', 'editModalVisible12']);
        $this->dispatch('contentUpdateSuccess');
    }
    public function openEditModal13()
    {
        $this->editModalVisible13 = true;
    }

    public function closeEditModal13()
    {
        $this->editModalVisible13 = false;
    }

    public function updateTitle13Content()
    {
        $this->validate([
            'title13' => 'required|string|max:255',
            'des13' => 'required|string',
            'createImages' => 'nullable|image|max:2048',
        ]);

        $newInsights = $this->NewInsights() ?? NewInsight::create();

        $newInsights->update([
            'title_13' => $this->title13,
            'description_13' => $this->des13,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('NewInsightsImages', 'public');
            if ($newInsights->title_13_image_path) {
                Storage::disk('public')->delete($newInsights->title_13_image_path);
            }
            $newInsights->update(['title_13_image_path' => $imagePath]);
        }

        $this->reset(['createImages', 'editModalVisible13']);
        $this->dispatch('contentUpdateSuccess');
    }

    public function openEditModal14()
    {
        $this->editModalVisible14 = true;
    }

    public function closeEditModal14()
    {
        $this->editModalVisible14 = false;
    }

    public function updateTitle14Content()
    {
        $this->validate([
            'title14' => 'required|string|max:255',
            'des14' => 'required|string',
            'createImages' => 'nullable|image|max:2048',
        ]);

        $newInsights = $this->NewInsights() ?? NewInsight::create();

        $newInsights->update([
            'title_14' => $this->title14,
            'description_14' => $this->des14,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('NewInsightsImages', 'public');
            if ($newInsights->title_14_image_path) {
                Storage::disk('public')->delete($newInsights->title_14_image_path);
            }
            $newInsights->update(['title_14_image_path' => $imagePath]);
        }

        $this->reset(['createImages', 'editModalVisible14']);
        $this->dispatch('contentUpdateSuccess');
    }
    public function openEditModal15()
    {
        $this->editModalVisible15 = true;
    }

    public function closeEditModal15()
    {
        $this->editModalVisible15 = false;
    }

    public function updateTitle15Content()
    {
        $this->validate([
            'title15' => 'required|string|max:255',
            'des15' => 'required|string',
            'createImages' => 'nullable|image|max:2048',
        ]);

        $newInsights = $this->NewInsights() ?? NewInsight::create();

        $newInsights->update([
            'title_15' => $this->title15,
            'description_15' => $this->des15,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('NewInsightsImages', 'public');
            if ($newInsights->title_15_image_path) {
                Storage::disk('public')->delete($newInsights->title_15_image_path);
            }
            $newInsights->update(['title_15_image_path' => $imagePath]);
        }

        $this->reset(['createImages', 'editModalVisible15']);
        $this->dispatch('contentUpdateSuccess');
    }
    public function openEditModal16()
    {
        $this->editModalVisible16 = true;
    }

    public function closeEditModal16()
    {
        $this->editModalVisible16 = false;
    }

    public function updateTitle16Content()
    {
        $this->validate([
            'title16' => 'required|string|max:255',
            'des16' => 'required|string',
            'createImages' => 'nullable|image|max:2048',
        ]);

        $newInsights = $this->NewInsights() ?? NewInsight::create();

        $newInsights->update([
            'title_16' => $this->title16,
            'description_16' => $this->des16,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('NewInsightsImages', 'public');
            if ($newInsights->title_16_image_path) {
                Storage::disk('public')->delete($newInsights->title_16_image_path);
            }
            $newInsights->update(['title_16_image_path' => $imagePath]);
        }

        $this->reset(['createImages', 'editModalVisible16']);
        $this->dispatch('contentUpdateSuccess');
    }
    public function openEditModal17()
    {
        $this->editModalVisible17 = true;
    }

    public function closeEditModal17()
    {
        $this->editModalVisible17 = false;
    }

    public function updateTitle17Content()
    {
        $this->validate([
            'title17' => 'required|string|max:255',
            'des17' => 'required|string',
            'createImages' => 'nullable|image|max:2048',
        ]);

        $newInsights = $this->NewInsights() ?? NewInsight::create();

        $newInsights->update([
            'title_17' => $this->title17,
            'description_17' => $this->des17,
        ]);

        if ($this->createImages) {
            $imagePath = $this->createImages->store('NewInsightsImages', 'public');
            if ($newInsights->title_17_image_path) {
                Storage::disk('public')->delete($newInsights->title_17_image_path);
            }
            $newInsights->update(['title_17_image_path' => $imagePath]);
        }

        $this->reset(['createImages', 'editModalVisible17']);
        $this->dispatch('contentUpdateSuccess');
    }
    public function render()
    {
        return view('livewire.news-insights-page', [
            'newInsights' => $this->NewInsights(),
        ]);
    }

}
