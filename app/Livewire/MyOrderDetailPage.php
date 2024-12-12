<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Order Details')]
class MyOrderDetailPage extends Component
{

    public $order_id;

    public $order;

    public function mount($order_id)
    {
        $this->order_id = $order_id;

        $this->order = Order::where([['id', $this->order_id], ['user_id', auth()->id()]])->firstorFail();;
    }

    public function render()
    {
        $this->order = Order::where([['id', $this->order_id], ['user_id', auth()->id()]])->firstorFail();

        return view('livewire.my-order-detail-page', [
            'order' => $this->order,
            'orderinfo' => $this->order->orderinfo,
            'order_stripe' => $this->order->orderstripe,
        ]);
    }
}