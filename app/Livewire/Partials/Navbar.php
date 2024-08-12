<?php

namespace App\Livewire\Partials;

use App\Models\ServiceCategory;
use Livewire\Attributes\On;
use Livewire\Component;

class Navbar extends Component
{

    public function mount(){

    }


    public function render()
    {
        $categories = ServiceCategory::get();

        return view('livewire.partials.navbar', [
            'categories' => $categories
        ]);
    }
}