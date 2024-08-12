<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;

class PostDetailPage extends Component
{
    public $slug;

    public function mount($slug)
    {
        $this->slug = $slug;
    }

    public function render()
    {
        $post = Post::where('slug', $this->slug)->firstorFail();

        $similar_posts = Post::where('is_active', 1)->where('id', '!=', $post->id)->latest()->paginate(5);

        $pagetitle = $post->meta_title ? $post->meta_title : $post->title . ' | Blog';

        return view('livewire.post-detail-page', [
            'post' => $post,
            'similar_posts' => $similar_posts,
        ])->title($pagetitle);
    }
}