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



    #[Validate('required')]
    public $first_name;
    #[Validate('required')]
    public $last_name;
    #[Validate('required')]
    public $phone;
    #[Validate('required')]
    public $type_of_paper;
    #[Validate('required')]
    public $type_of_service;
    #[Validate('required')]
    public $urgency;
    #[Validate('required')]
    public $quality_level;
    #[Validate('required')]
    public $no_of_pages;
    #[Validate('required')]
    public $software_service;
    #[Validate('required')]
    public $subject_area;
    #[Validate('required')]
    public $plagiarism_report;
    #[Validate('required')]
    public $your_topic;
    #[Validate(['attach_files.*' => 'mimetypes:application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation,text/plain,image/gif,image/jpeg,image/png,image/svg+xml,image/tiff,image/webp|max:1024'])]
    public $attach_files;
    #[Validate('required')]
    public $academic_level;
    #[Validate('required')]
    public $writing_style;
    #[Validate('required')]
    public $preferred_language;
    #[Validate('required')]
    public $required_references;
    #[Validate('required')]
    public $detailed_instructions;
    #[Validate('required')]
    public $find_us;
    #[Validate('required')]
    public $payment_method;

    public $calculated_price = 0;
    public $price_per_page = 0;
    public $plag_price = 0;

    // public $settings = setting();




    public function mount() {



        $cart_items = CartManagement::getAllCartItemsFromCookie();

        if (count($cart_items) == 0) {
            return redirect('/products');
        }
    }

    public function field_change() {
        $settings = setting();
        $pricing = 0;

        // Type Of Paper
        if($settings["type_of_paper"]["active"] && $this->type_of_paper != null){
            $items = $settings["type_of_paper"]["items"];
            $index = array_search($this->type_of_paper, array_column($items, 'title'));
            $pricing = $pricing + $items[$index]['price'];
        }

        // Type Of Service
        if($settings["type_of_service"]["active"] && $this->type_of_service != null){
            $items = $settings["type_of_service"]["items"];
            $index = array_search($this->type_of_service, array_column($items, 'title'));
            $pricing = $pricing + $items[$index]['price'];
        }

        // Urgency
        if($settings["urgency"]["active"] && $this->urgency != null){
            $items = $settings["urgency"]["items"];
            $index = array_search($this->urgency, array_column($items, 'title'));
            $pricing = $pricing + $items[$index]['price'];
        }

        // Quality_level
        if($settings["quality_level"]["active"] && $this->quality_level != null){
            $items = $settings["quality_level"]["items"];
            $index = array_search($this->quality_level, array_column($items, 'title'));
            $pricing = $pricing + $items[$index]['price'];
        }

        // Software Service
        if($settings["software_service"]["active"] && $this->software_service != null){
            $items = $settings["software_service"]["items"];
            $index = array_search($this->software_service, array_column($items, 'title'));
            $pricing = $pricing + $items[$index]['price'];
        }

        $this->price_per_page = $pricing;


        // No of Pages
        if($settings["no_of_pages"]["active"] && $this->no_of_pages != null){
            $pages = $this->no_of_pages;
            $pricing = $pricing * $pages;
        }

        // Plagiarism Report
        if($settings["plagiarism_report"]["active"] && $this->plagiarism_report != null && $this->no_of_pages != null){
            if($this->plagiarism_report == 'Yes'){
                $plag_price = $settings["plagiarism_report"]["price"];
                $plag_words = $settings["plagiarism_report"]["words"];
                $selected_words = $this->no_of_pages*$settings['no_of_pages']['words'];
                $plag_number = ceil($selected_words/$plag_words);
                $plag_pricing = $plag_price * $plag_number;
                $this->plag_price = $plag_price * $plag_number;


                $pricing = $pricing + $plag_pricing;
            }
        }


        $this->calculated_price = $pricing;
    }

    public function placeOrder()
    {
        // $this->validate();
        // $this->validate([
            // 'first_name' => 'required',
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
            // 'attach_files' => 'required',
            // 'academic_level' => 'required',
            // 'writing_style' => 'required',
            // 'preferred_language' => 'required',
            // 'required_references' => 'required',
            // 'detailed_instructions' => 'required',
            // 'find_us' => 'required',
            // 'payment_method' => 'required',

        // ]);

        $cart_items = CartManagement::getAllCartItemsFromCookie();

        $line_items = [];

        $line_items[] = [
            'price_data' => [
                'currency' => 'gbp',
                'unit_amount' => $this->calculated_price * 100,
                'product_data' => [
                    'name' => "Assignment Writer",
                ]
            ],
            'quantity' => 1,
        ];
        // foreach ($cart_items as $item) {
        // }

        $order = new Order();
        $order->user_id = auth()->user()->id;
        $order->grand_total = $this->calculated_price;
        $order->payment_method = $this->payment_method;
        $order->payment_status = 'pending';
        $order->status = 'new';
        $order->currency = 'gbp';
        $order->shipping_amount = 0;
        $order->shipping_method = 0;
        $order->notes = 'Order placed by ' . auth()->user()->name;

        $attach_files_path = [];
        if($this->attach_files != null) {
            foreach ($this->attach_files as $attach_file) {
                $file_name = md5($attach_file . microtime()).'.'.$attach_file->extension();
                $attach_files_path[] = 'order-attachments/' . $file_name;
                $attach_file->storePubliclyAs('order-attachments', $file_name, 'public');
            }
        }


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
        $orderinfo->attach_files = $attach_files_path;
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
                'cancel_url' =>  url()->previous(),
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