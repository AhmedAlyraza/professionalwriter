<?php

namespace App\Livewire;

use App\Mail\OrderConfirmed;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Stripe\Checkout\Session;
use Stripe\Stripe;

#[Title('Success - Ecommerce')]

class SuccessPage extends Component
{

    #[Url]
    public $session_id;

    #[Url]
    public $order_id;


    public function mount()
    {
        if(!$this->order_id){
            return redirect(route('checkout'));
        }
    }

    public function render()
    {
        $latest_order = Order::where('id', $this->order_id)->firstorFail();

        if($this->session_id) {
            Stripe::setApiKey(env('STRIPE_SECRET'));
            $session_info = Session::retrieve($this->session_id);


            if ($session_info->payment_status != 'paid') {
                $latest_order->payment_status = 'failed';
                $latest_order->save();
                return redirect()->route('cancel');
            }

            elseif ($session_info->payment_status == 'paid') {
                $latest_order->payment_status = 'paid';
                $latest_order->save();
                Mail::to($latest_order->email)->send(new OrderConfirmed($latest_order));
            }
            // dd($session_info);
        }

        return view('livewire.success-page', [
            'order' => $latest_order,
        ]);
    }
}