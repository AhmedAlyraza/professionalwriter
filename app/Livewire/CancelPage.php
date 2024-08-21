<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;

#[Title('Order Cancel')]

class CancelPage extends Component
{

    #[Url]
    public $orderid;

    public function mount()
    {

    }

    public function render()
    {
        $orderid = null;
        if($this->orderid){
            $orderid = $this->orderid;
        }

        return view('livewire.cancel-page', [
            'order_id' => $orderid,
        ]);
    }
}