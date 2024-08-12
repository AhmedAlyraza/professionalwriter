<?php

namespace App\Livewire;

use App\Models\Service;
use App\Models\ServiceCategory;
use Livewire\Attributes\Title;
use Livewire\Component;

// #[Title('Service Detail - Professional Writer')]

class ServiceDetailPage extends Component
{

    public $category_slug;
    public $slug;

    public function mount($category_slug, $slug)
    {
        $this->category_slug = $category_slug;
        $this->slug = $slug;
    }

    public function render()
    {
        $service = Service::where('slug', $this->slug)->firstorFail();

        if($service->category->slug != $this->category_slug){
            return abort(404);
        }

        $categories = ServiceCategory::get();

        $pagetitle = $service->meta_title ? $service->meta_title : $service->title . ' | Services';

        return view('livewire.service-detail-page', [
            'service' => $service,
            'categories' => $categories
        ])
        ->title($pagetitle);
    }
}