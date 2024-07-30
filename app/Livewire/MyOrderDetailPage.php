<?php

namespace App\Livewire;

use App\Models\Address;
use App\Models\Order;
use App\Models\OrderInfo;
use App\Models\OrderItem;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Order Detatil')]
class MyOrderDetailPage extends Component
{

    public $order_id;

    public function mount($order_id)
    {
        $this->order_id = $order_id;
        $order_available = Order::where([['id', $this->order_id], ['user_id', auth()->id()]])->firstorFail();

        // if ($order_available) {
        //     return redirect('/my-orders');
        // }
    }

    public function render()
    {
        $orderinfo = OrderInfo::where('order_id', $this->order_id)->first();
        $order = Order::where('id', $this->order_id)->first();

        return view('livewire.my-order-detail-page', [
            'orderinfo' => $orderinfo,
            'order' => $order,
        ]);
    }
}