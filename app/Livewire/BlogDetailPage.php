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


        $similar_posts = Post::query()->where('is_active', 1)->where('id', '!=', $post->id)->latest()->limit(5);

        return view('livewire.blog-detail-page', [
            'post' => $post,
            'similar_posts' => $similar_posts->paginate(5),
        ])->title($post->title);
    }
}