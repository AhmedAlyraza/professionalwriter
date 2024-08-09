<?php

namespace App\Livewire;

use App\Models\Post;
use App\Models\PostCategory;
use Livewire\Component;

class BlogCategoryPage extends Component
{
    public $slug;

    public function mount($slug)
    {
        $this->slug = $slug;
    }

    public function render()
    {

        $category = PostCategory::where('slug', $this->slug)->firstorFail();

        $posts = $category->posts()->where('is_active', 1);


        return view('livewire.blog-category-page',
        [
            'heading' => $category->name,
            'category' => $category,
            'posts' => $posts->paginate(10)
        ])->title($category->name . ' | Blog Category');
    }
}