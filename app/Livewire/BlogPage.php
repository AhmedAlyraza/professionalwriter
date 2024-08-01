<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Blog - Professional Writer')]

class BlogPage extends Component
{

    public function render()
    {
        $posts = Post::where('is_active', 1)->get();


        return view('livewire.blog-page',
        [
            'posts' => $posts
        ]);
    }
}