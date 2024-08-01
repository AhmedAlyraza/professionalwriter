<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;

class BlogDetailPage extends Component
{
    public $slug;

    public function mount($slug)
    {
        $this->slug = $slug;
    }

    public function render()
    {
        $post = Post::where('slug', $this->slug)->firstorFail();

        return view('livewire.blog-detail-page', [
            'post' => $post
        ])->title($post->title);
    }
}