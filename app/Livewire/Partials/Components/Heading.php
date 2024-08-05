<?php

namespace App\Livewire\Partials\Components;

use Livewire\Component;

class Heading extends Component
{
    public $text;


    public function mount($text = null)
    {
        $this->text = $text;
    }

    public function render()
    {
        return view('livewire.partials.components.heading');
    }
}
