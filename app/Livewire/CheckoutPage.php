<?php

namespace App\Livewire;

use Stripe\Stripe;
use App\Models\Order;
use App\Models\Address;
use Livewire\Component;
use App\Mail\OrderPlaced;
use Stripe\Checkout\Session;
use Livewire\Attributes\Title;
use App\Helpers\CartManagement;
use App\Models\OrderInfo;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Validate;
use Livewire\WithFileUploads;

#[Title('Order Form')]

class CheckoutPage extends Component
{

    use WithFileUploads;

    #[Validate(['attach_files' => 'image|max:1024'])]
    public $attach_files;


    public $first_name;
    public $last_name;
    public $phone;
    public $type_of_paper;
    public $type_of_service;
    public $urgency;
    public $quality_level;
    public $no_of_pages;
    public $software_service;
    public $subject_area;
    public $plagiarism_report;
    public $your_topic;
    // public $attach_files;
    public $academic_level;
    public $writing_style;
    public $preferred_language;
    public $required_references;
    public $detailed_instructions;
    public $find_us;
    public $payment_method;



    public function mount() {
        $cart_items = CartManagement::getAllCartItemsFromCookie();

        if (count($cart_items) == 0) {
            return redirect('/products');
        }
    }

    public function placeOrder()
    {
        $this->validate([
            'first_name' => 'required',
            // 'last_name' => 'required',
            // 'phone' => 'required',
            // 'type_of_paper' => 'required',
            // 'type_of_service' => 'required',
            // 'urgency' => 'required',
            // 'quality_level' => 'required',
            // 'no_of_pages' => 'required',
            // 'software_service' => 'required',
            // 'plagiarism_report' => 'required',
            // 'subject_area' => 'required',
            // 'your_topic' => 'required',
            'attach_files' => 'required',
            // 'academic_level' => 'required',
            // 'writing_style' => 'required',
            // 'preferred_language' => 'required',
            // 'required_references' => 'required',
            // 'detailed_instructions' => 'required',
            // 'find_us' => 'required',
            // 'payment_method' => 'required',

        ]);

        $cart_items = CartManagement::getAllCartItemsFromCookie();

        $line_items = [];

        foreach ($cart_items as $item) {
            $line_items[] = [
                'price_data' => [
                    'currency' => 'gbp',
                    'unit_amount' => $item['unit_amount'] * 100,
                    'product_data' => [
                        'name' => $item['name'],
                    ]
                ],
                'quantity' => $item['quantity'],
            ];
        }

        $order = new Order();
        $order->user_id = auth()->user()->id;
        $order->grand_total = CartManagement::calculateGrandTotal($cart_items);
        $order->payment_method = $this->payment_method;
        $order->payment_status = 'pending';
        $order->status = 'new';
        $order->currency = 'gbp';
        $order->shipping_amount = 0;
        $order->shipping_method = 0;
        $order->notes = 'Order placed by ' . auth()->user()->name;

        $file_name = md5($this->attach_files . microtime()).'.'.$this->attach_files->extension();
        $this->attach_files->storeAs(path: 'order-attachments', name: $file_name);
        // $this->attach_files->store(path: 'order-attachments');


        $address = new Address();
        $address->first_name = $this->first_name;
        $address->last_name = $this->last_name;
        $address->phone = $this->phone;

        $orderinfo = new OrderInfo();
        $orderinfo->type_of_paper = $this->type_of_paper;
        $orderinfo->type_of_service = $this->type_of_service;
        $orderinfo->urgency = $this->urgency;
        $orderinfo->quality_level = $this->quality_level;
        $orderinfo->no_of_pages = $this->no_of_pages;
        $orderinfo->software_service = $this->software_service;
        $orderinfo->plagiarism_report = $this->plagiarism_report;
        $orderinfo->subject_area = $this->subject_area;
        $orderinfo->your_topic = $this->your_topic;
        $orderinfo->academic_level = $this->academic_level;
        $orderinfo->writing_style = $this->writing_style;
        $orderinfo->preferred_language = $this->preferred_language;
        $orderinfo->required_references = $this->required_references;
        $orderinfo->detailed_instructions = $this->detailed_instructions;
        $orderinfo->find_us = $this->find_us;


        $redirect_url = "";

        if ($this->payment_method == 'stripe') {
            Stripe::setApiKey(env('STRIPE_SECRET'));
            $sessionCheckout = Session::create([
                'payment_method_types' => ['card'],
                'customer_email' => auth()->user()->email,
                'line_items' => $line_items,
                'mode' => 'payment',
                'success_url' => route('success').'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' =>  route('cancel'),
            ]);

            $redirect_url = $sessionCheckout->url;
        } else {
            $redirect_url = route('success');
        }

        $order->save();
        $address->order_id = $order->id;
        $address->save();
        $orderinfo->order_id = $order->id;
        $orderinfo->save();
        $order->items()->createMany($cart_items);
        CartManagement::clearCartItems();
        // Mail::to(request()->user())->send(new OrderPlaced($order));
        return redirect($redirect_url);
    }

    public function render()
    {
        $cart_items = CartManagement::getAllCartItemsFromCookie();
        $grand_total = CartManagement::calculateGrandTotal($cart_items);
        return view(
            'livewire.checkout-page',
            [
                'cart_items' => $cart_items,
                'grand_total' => $grand_total,
                'order_settings' => setting()
            ]
        );
    }
}
