<?php

namespace App\Livewire\Partials;

use App\Models\ServiceCategory;
use Livewire\Attributes\On;
use Livewire\Component;

class Navbar extends Component
{

    public function render()
    {
        $categories = ServiceCategory::get();

        // dd($categories);

        return view('livewire.partials.navbar', [
            'categories' => $categories
        ]);
    }
}