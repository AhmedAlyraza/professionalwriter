<?php

namespace App\Livewire;

use App\Models\Service;
use Livewire\Attributes\Title;
use Livewire\Component;

// #[Title('Service Detail - Professional Writer')]

class ServiceDetailPage extends Component
{

    public $slug;

    public function mount($slug)
    {
        $this->slug = $slug;
    }

    public function render()
    {
        $service = Service::where('slug', $this->slug)->firstorFail();
        // dd($service->featuredImage->path);

        return view('livewire.service-detail-page', [
            'service' => $service
        ])->title($service->title . ' | Services');
    }
}