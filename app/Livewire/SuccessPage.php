<?php

namespace App\Livewire;

use App\Mail\OrderConfirmed;
use App\Mail\OrderConfirmedAdmin;
use App\Models\Order;
use App\Services\PayPalClient;
use PayPalCheckoutSdk\Orders\OrdersCaptureRequest;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Stripe\Checkout\Session;
use Stripe\Stripe;

#[Title('Success')]

class SuccessPage extends Component
{

    #[Url]
    public $token;

    #[Url]
    public $orderid;


    public function mount()
    {
        if(!$this->orderid){
            return redirect(route('order'));
        }
    }

    public function render()
    {
        $latest_order = Order::where('id', $this->orderid)->firstorFail();

        if($this->token) {
            $client = PayPalClient::client();

            $request = new OrdersCaptureRequest($this->token); // Use sessionid as the PayPal order ID
            $request->prefer('return=representation');

            try {
                $response = $client->execute($request);

                if ($response->result->status === 'COMPLETED') {
                    $latest_order->payment_status = 'paid';
                    $latest_order->save();

                    // Send confirmation emails
                    Mail::to($latest_order->email)->send(new OrderConfirmed($latest_order));
                    Mail::to(config('app.admin_email'))->send(new OrderConfirmedAdmin($latest_order));
                } else {
                    $latest_order->payment_status = 'failed';
                    $latest_order->save();
                    return redirect()->route('cancel');
                }
            } catch (\Exception $e) {
                $latest_order->payment_status = 'failed';
                $latest_order->save();
                return redirect()->route('cancel');
            }


            // Stripe::setApiKey(env('STRIPE_SECRET'));
            // $session_info = Session::retrieve($this->sessionid);


            // if ($session_info->payment_status != 'paid') {
            //     $latest_order->payment_status = 'failed';
            //     $latest_order->save();
            //     return redirect()->route('cancel');
            // }

            // elseif ($session_info->payment_status == 'paid') {
            //     $latest_order->payment_status = 'paid';
            //     $latest_order->save();
            //     Mail::to($latest_order->email)->send(new OrderConfirmed($latest_order));
            //     Mail::to(config('app.admin_email'))->send(new OrderConfirmedAdmin($latest_order));
            // }
            // dd($session_info);
        }

        return view('livewire.success-page', [
            'order' => $latest_order,
        ]);
    }
}