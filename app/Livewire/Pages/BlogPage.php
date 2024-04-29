<?php

namespace App\Livewire\Pages;

use App\Livewire\SuccessAlert;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\FinalBlogPosts;
use App\UpdateImage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class BlogPage extends Component
{
    use WithPagination;
    use WithFileUploads;
    use UpdateImage;

    public $blogUpdateImageStatus = false;
    public $createImages;
    public $updateAboutusIntroStatus = false;
    public $aboutusDesc = '';
    public $categoryId;
    public $search = '';
    public $trendingPosts;

    #[Computed]
    public function blog()
    {
        $blog = Blog::first();
        return $blog;
    }

    #[Computed]
    public function finalBlogPosts()
    {
        $search = $this->search;

        if ($this->categoryId) {
            $finalBlogPosts = FinalBlogPosts::where('category_id', $this->categoryId)->paginate(3);
        } elseif ($search) {
            $finalBlogPosts = FinalBlogPosts::with('blog_category')->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            })
                ->orWhereHas('blog_category', function ($query) use ($search) {
                    $query->where('category_name', 'like', '%' . $search . '%');
                })
                ->paginate(3);
        } else {
            $finalBlogPosts = FinalBlogPosts::paginate(3);
        }
        return $finalBlogPosts;
    }

    #[Computed]
    public function blogCategories()
    {
        $category = BlogCategory::get();
        return $category;
    }

    public function updateMainImageModal()
    {
        $this->blogUpdateImageStatus = true;
    }

    public function closeUpdateMainImageModal()
    {
        $this->blogUpdateImageStatus = false;
    }

    public function choosePhoto()
    {
    }

    public function updateImage()
    {
        $newPhoto = $this->createImages;
        $oldPhoto = $this->blog()->main_image_path;
        $imagePath = 'blogImages';
        $acceptModal = $this->blog();
        $columnName = 'main_image_path';

        $this->updateSingleImage($newPhoto, $oldPhoto, $imagePath, $acceptModal, $columnName);
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function aboutusIntroModal()
    {
        $this->updateAboutusIntroStatus = true;
        $this->aboutusDesc = $this->blog()->aboutus_description;
    }

    public function closeAboutusIntroModal()
    {
        $this->updateAboutusIntroStatus = false;
    }

    public function updateAboutus()
    {
        $this->blog()->update([
            'aboutus_description' => $this->aboutusDesc
        ]);
        $this->dispatch('updateSuccess')->to(SuccessAlert::class);
    }

    public function countView($id)
    {
        $query = FinalBlogPosts::findOrFail($id);
        $query->increment('view', 1);
    }

    public function chooseCategory($id)
    {
        $this->categoryId = $id;
        $this->finalBlogPosts();
    }

    public function searchBlog()
    {
        $this->finalBlogPosts();
    }

    public function mount()
    {
        $maxValue = FinalBlogPosts::max('view');

        $finalBlogPosts = FinalBlogPosts::with('blog_category')
        ->orderBy('view', 'desc')
        ->whereBetween('view', [max(1, $maxValue - 5), $maxValue])
        ->get();

        // dd($finalBlogPosts);

        $this->trendingPosts = $finalBlogPosts;
    }

    public function render()
    {
        return view('livewire.pages.blog-page');
    }
}
