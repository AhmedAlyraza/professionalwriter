<?php

namespace App\Livewire\Partials;

use App\Models\ServiceCategory;
use Livewire\Component;

class Footer extends Component
{
    public function render()
    {
        $categories = ServiceCategory::get();
        $settings = setting();

        return view('livewire.partials.footer', [
            'categories' => $categories,
            'settings' => $settings
        ]);
    }
}