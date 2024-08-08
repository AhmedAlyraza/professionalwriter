<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;

#[Title('Order Cancel')]

class CancelPage extends Component
{

    #[Url]
    public $order_id;

    public function mount()
    {

    }

    public function render()
    {
        $order_id = null;
        if($this->order_id){
            $order_id = $this->order_id;
        }

        return view('livewire.cancel-page', [
            'order_id' => $order_id,
        ]);
    }
}
