<?php

namespace App\Livewire;

use App\Models\Post;
use App\Models\PostCategory;
use Livewire\Component;

class BlogCategoryPage extends Component
{
    public $slug;
    public $category;

    public function mount($slug)
    {
        $this->slug = $slug;
        $this->category = PostCategory::where('slug', $this->slug)->firstorFail();
    }

    public function render()
    {
        $posts = Post::query()->where([['is_active', 1], ['category_id' , $this->category->id]]);

        return view('livewire.blog-category-page',
        [
            'heading' => $this->category->name,
            'posts' => $posts->paginate(10)
        ])->title($this->category->name . ' - Blog');
    }
}