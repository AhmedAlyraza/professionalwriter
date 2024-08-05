<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Blog - Professional Writer')]

class BlogPage extends Component
{

    use WithPagination;

    public function render()
    {
        $posts = Post::query()->where('is_active', 1);

        // dd($posts);

        return view('livewire.blog-page',
        [
            'posts' => $posts->paginate(10)
        ]);
    }
}