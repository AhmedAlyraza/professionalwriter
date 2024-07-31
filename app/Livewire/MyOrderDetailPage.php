<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\OrderInfo;
use App\Models\OrderStripe;
use Livewire\Attributes\Title;
use Livewire\Component;
use Stripe\Stripe;
use Stripe\Checkout\Session;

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

    public function pay_now(){
        $order_stripe = OrderStripe::where('order_id', $this->order_id)->first();

        Stripe::setApiKey(env('STRIPE_SECRET'));
        $session_info = Session::retrieve($order_stripe->checkout_session_id);

        return redirect($session_info->url);

        // dd($session_info);
    }

    public function render()
    {
        $order = Order::where('id', $this->order_id)->first();
        $orderinfo = OrderInfo::where('order_id', $this->order_id)->first();
        $order_stripe = OrderStripe::where('order_id', $this->order_id)->first();

        // $coupon = Order::find(1);
        // dd($order->coupon);

        return view('livewire.my-order-detail-page', [
            'order' => $order,
            'orderinfo' => $orderinfo,
            'order_stripe' => $order_stripe,
        ]);
    }
}