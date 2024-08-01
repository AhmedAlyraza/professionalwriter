<?php

namespace App\Livewire;

use App\Models\Service;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Categories - Professional Writer')]

class ServicesPage extends Component
{
    public function render()
    {
        $services = Service::where('is_active', 1)->get();
        return view('livewire.services-page',
        [
            'services' => $services
        ]);
    }
}
