<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Attributes\Title;
use Livewire\Component;
use App\Services\PayPalClient;
use Exception;
use PayPalCheckoutSdk\Orders\OrdersCaptureRequest;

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

    // public function pay_now(){

    //     $token = $this->order->orderstripe->checkout_session_id;

    //     if($token){
    //         try {
    //             $client = PayPalClient::client();

    //             // Capture the payment using the saved PayPal Order ID
    //             $request = new OrdersCaptureRequest($token);
    //             $response = $client->execute($request);

    //             $redirect_url = collect($response->result->links)
    //                     ->firstWhere('rel', 'approve')
    //                     ->href;

    //             if ($response->result->status === 'COMPLETED') {
    //                 $this->order->payment_status = 'paid';
    //                 $this->order->save();

    //                 // Redirect to success page
    //                 return route('success').'?order_id='. $this->order->id;
    //             } else {
    //                 throw new Exception('Payment not completed.');
    //             }
    //         } catch (\Exception $e) {
    //             dd($e->getMessage());
    //             // \Log::error('PayPal Capture Error: ' . $e->getMessage());
    //             return redirect()->route('cancel')->withErrors('Payment failed. Please try again.');
    //         }
    //     }



    //     // $order_stripe = OrderStripe::where('order_id', $this->order_id)->first();

    //     // Stripe::setApiKey(env('STRIPE_SECRET'));
    //     // $session_info = Session::retrieve($order_stripe->checkout_session_id);

    //     // return redirect($session_info->url);

    //     // dd($session_info);
    // }

    public function render()
    {
        $this->order = Order::where([['id', $this->order_id], ['user_id', auth()->id()]])->firstorFail();

        // dd($order->orderstripe);

        return view('livewire.my-order-detail-page', [
            'order' => $this->order,
            'orderinfo' => $this->order->orderinfo,
            'order_stripe' => $this->order->orderstripe,
        ]);
    }
}