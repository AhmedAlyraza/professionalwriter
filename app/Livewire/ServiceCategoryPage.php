<?php

namespace App\Livewire;

use App\Models\ServiceCategory;
use Livewire\Component;

class ServiceCategoryPage extends Component
{
    public $slug;

    public function mount($slug)
    {
        $this->slug = $slug;
    }

    public function render()
    {
        $category = ServiceCategory::where('slug', $this->slug)->firstorFail();

        $services = $category->services()->where('is_active', 1);

        return view('livewire.service-category-page',
        [
            'heading' => $category->name,
            'services' => $services->paginate(10)
        ])->title($category->name . ' | Service Category');
    }
}