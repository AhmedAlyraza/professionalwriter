<?php

namespace App\Livewire;

use App\Models\Service;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Solutions')]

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