<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;
use App\Mail\OrderPlaced;
use App\Mail\OrderPlacedAdmin;
use App\Models\Coupon;
use App\Services\PayPalClient;
use PayPalCheckoutSdk\Orders\OrdersCreateRequest;
use Livewire\Attributes\Title;
use App\Models\OrderInfo;
use App\Models\OrderStripe;
use App\Models\User;
use Exception;
use Livewire\Attributes\Url;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Validate;
use Livewire\WithFileUploads;

use function Filament\Support\format_number;

#[Title('Order')]

class CheckoutPage extends Component
{

    use WithFileUploads;


    #[Url]
    public $paper;

    #[Url]
    public $service;

    #[Url]
    public $quality;

    #[Url]
    public $urg;

    #[Url]
    public $pages;

    #[Url]
    public $currency;


    public $email;
    public $account = false;
    public $password;

    public $showCoupon = false;


    #[Validate('required')]
    public $full_name;
    #[Validate('required|numeric|digits_between:9,12')]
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
    public $no_of_pages = 1;

    public $software_service;
    #[Validate('required')]
    public $subject_area;
    #[Validate('required')]
    public $plagiarism_report = 'No';
    #[Validate('required')]
    public $your_topic;
    #[Validate(['attach_files.*' => 'mimetypes:application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation,text/plain,image/gif,image/jpeg,image/png,image/svg+xml,image/tiff,image/webp|max:20000'])]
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
    public $subtotal = 0;

    public $coupon_code;
    public $coupon_disabled = true;
    public $discounted_price = null;
    public $coupon_used = null;

    public $settings = null;


    public $user_currency = "GBP";
    public $exchange_api_response = null;
    public $exchange_amount = 1;


    public function mount() {
        $this->settings = setting();

        if($this->paper || $this->service || $this->pages){
            $this->type_of_paper = $this->paper;
            $this->type_of_service = $this->service;
            $this->quality_level = $this->quality;
            $this->urgency = $this->urg;
            $this->no_of_pages = $this->pages;

            if($this->currency == 'GBP' || $this->currency ==  'USD' || $this->currency ==  'EUR'){
                $this->user_currency = $this->currency;
                $this->currency_change();
            }

            $this->field_change();
        }
    }

    public function currency_change() {
        if($this->user_currency != 'GBP'){
            if($this->exchange_api_response == null){
                // $req_url = 'https://v6.exchangerate-api.com/v6/d20d73ae20c6f8131a1ca10e/latest/GBP';
                // $response_json = file_get_contents($req_url);

                $req_url = 'https://api.exchangerate-api.com/v4/latest/GBP';
                $response_json = Http::get($req_url);

                // Continuing if we got a result
                if(false !== $response_json) {

                    // Try/catch for json_decode operation
                    try {

                        // Decoding
                        $response = json_decode($response_json);
                        // Check for success

                        if($response->rates) {
                            $this->exchange_api_response = $response->rates;
                            // dd('chal');

                            if($this->user_currency == 'GBP'){
                                $this->exchange_amount = $response->rates->GBP;
                            }else if ($this->user_currency == 'USD'){
                                $this->exchange_amount = $response->rates->USD;
                            }else if ($this->user_currency == 'EUR'){
                                $this->exchange_amount = $response->rates->EUR;
                            }

                        }

                    }
                    catch(Exception $e) {
                        // Handle JSON parse error...
                    }

                }
            }else {

                if($this->user_currency == 'GBP'){
                    $this->exchange_amount = $this->exchange_api_response->GBP;
                }else if ($this->user_currency == 'USD'){
                    $this->exchange_amount = $this->exchange_api_response->USD;
                }else if ($this->user_currency == 'EUR'){
                    $this->exchange_amount = $this->exchange_api_response->EUR;
                }
            }
        }else{
            $this->exchange_amount = 1;
        }
    }


    public function rules()
    {
        if($this->account){
            return [
                'email' => 'required|email|unique:users|max:255',
                'password' => Password::min(8)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols()
                ->uncompromised(),
            ];
        }else{
            return [
                'email' => 'required|email|max:255',
            ];
        }
    }


    public function field_change() {
        $settings = $this->settings;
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


        $this->coupon_disabled = false;
        $this->discounted_price = null;
        $this->subtotal = $pricing;
        $this->calculated_price = $pricing;
    }

    public function decrementCount ($field)
    {
        if($field == 'page'){
            if($this->no_of_pages > 1){
                $this->no_of_pages--;
                $this->field_change();
            }
        }
        else if($field == 'reference'){
            if($this->required_references > 0){
                $this->required_references--;
            }
        }
    }
    public function incrementCount ($field)
    {
        if($field == 'page'){
            if($this->no_of_pages < $this->settings['no_of_pages']['pages']){
                $this->no_of_pages++;
                $this->field_change();
            }
        }
        else if($field == 'reference'){
            if($this->required_references < $this->settings['required_references']['last_number']){
                $this->required_references++;
            }
        }
    }

    public function discount(){
        $this->validate([
            'coupon_code' => 'required'
        ]);

        $coupon = Coupon::where('code', $this->coupon_code)->first();

        if($this->discounted_price == null){
            if($coupon != null){
                if($coupon->active){

                    if($coupon->discount_type == 'fixed'){
                        $this->discounted_price = $coupon->discount_value;
                    }
                    else if($coupon->discount_type == 'percentage'){
                        $this->discounted_price = $this->calculated_price * ($coupon->discount_value / 100);
                    }
                    $this->calculated_price = $this->calculated_price - $this->discounted_price;
                    $this->coupon_disabled = true;
                    $this->coupon_used = $coupon;

                }else{
                    $this->addError('coupon_code', 'Invalid Code');
                }
            }else{
                $this->addError('coupon_code', 'Invalid Code');
            }
        }
        // dd($this->coupon_used->id);

        // $this->coupon_code->error = 'abc';
        // dd($coupon->discount_type);
    }

    public function placeOrder()
    {
        $this->validate();

        $line_items = [];

        $line_items[] = [
            'price_data' => [
                'currency' => 'gbp',
                'unit_amount' => $this->calculated_price * 100,
                'product_data' => [
                    'name' => "Professional Writer UK",
                ]
            ],
            'quantity' => 1,
        ];

        if($this->account){
            $user = User::create([
                'name' => $this->full_name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
            ]);

            auth()->login($user);
        }

        $order = new Order();
        $order->user_id = auth()->user() ? auth()->user()->id : null;
        $order->full_name = $this->full_name;
        $order->phone = $this->phone;
        $order->email = $this->email;
        $order->grand_total = $this->calculated_price;
        $order->payment_method = $this->payment_method;
        $order->payment_status = 'pending';
        $order->status = 'new';
        $order->currency = 'gbp';
        $order->coupon_id = $this->coupon_used ? $this->coupon_used->id : null;
        $order->notes = 'Order placed by ' . $this->full_name;

        $attach_files_path = [];
        if($this->attach_files != null) {
            foreach ($this->attach_files as $attach_file) {
                $file_name = md5($attach_file . microtime()).'.'.$attach_file->extension();
                $attach_files_path[] = 'order-attachments/' . $file_name;
                $attach_file->storePubliclyAs('order-attachments', $file_name, 'public');
            }
        }

        if($this->coupon_used){
            $coupon = Coupon::where('code', $this->coupon_code)->first();
            $coupon->used = $coupon->used + 1;
        }

        $no_of_pages_formated = $this->no_of_pages . ' ' . ($this->no_of_pages == 1 ? 'Page - (' : 'Pages - (') . format_number($this->no_of_pages * $this->settings['no_of_pages']['words']) . ') words';

        $orderinfo = new OrderInfo();
        $orderinfo->type_of_paper = $this->type_of_paper;
        $orderinfo->type_of_service = $this->type_of_service;
        $orderinfo->urgency = $this->urgency;
        $orderinfo->quality_level = $this->quality_level;
        $orderinfo->no_of_pages = $no_of_pages_formated;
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



        $order->save();
        $orderinfo->order_id = $order->id;
        $orderinfo->save();

        if($this->coupon_used){
            $coupon ->save();
        }
        // Mail::to(request()->user())->send(new OrderPlaced($order));
        Mail::to($this->email)->send(new OrderPlaced($order));
        Mail::to(config('app.admin_email'))->send(new OrderPlacedAdmin($order));

        // $redirect_url = "";

        // if ($this->payment_method == 'stripe') {
        //     Stripe::setApiKey(env('STRIPE_SECRET'));
        //     $sessionCheckout = Session::create([
        //         'payment_method_types' => ['card'],
        //         'customer_email' => $this->email,
        //         'line_items' => $line_items,
        //         'mode' => 'payment',
        //         'success_url' => route('success').'?sessionid={CHECKOUT_SESSION_ID}&orderid='. $order->id,
        //         'cancel_url' =>  route('cancel').'?orderid='. $order->id,
        //     ]);

        //     $order_stripe = new OrderStripe();
        //     $order_stripe->order_id = $order->id;
        //     $order_stripe->checkout_session_id = $sessionCheckout->id;
        //     $order_stripe->save();

        //     $redirect_url = $sessionCheckout->url;
        // } else {
        //     $redirect_url = route('success').'?order_id='. $order->id;
        // }


        // return redirect($redirect_url);

        $redirect_url = "";

        if ($this->payment_method == 'paypal') {
            $client = PayPalClient::client();

            // dd($client);

            // Create a new PayPal order
            $request = new OrdersCreateRequest();
            $request->prefer('return=representation');
            $request->body = [
                'intent' => 'CAPTURE',
                'purchase_units' => [
                    [
                        'amount' => [
                            'currency_code' => 'GBP',
                            'value' => $this->calculated_price, // Replace with order total
                        ],
                        'description' => 'Order Payment',
                    ],
                ],
                'application_context' => [
                    'cancel_url' => route('cancel') . '?orderid=' . $order->id,
                    'return_url' => route('success') . '?orderid=' . $order->id,
                ],
            ];

            try {
                $response = $client->execute($request);

                if ($response->statusCode === 201){
                    $paypalOrderId = $response->result->id;


                    $redirect_url = collect($response->result->links)
                        ->firstWhere('rel', 'approve')
                        ->href; // Extract approval URL


                    $order_stripe = new OrderStripe();
                    $order_stripe->order_id = $order->id;
                    $order_stripe->checkout_session_id = $redirect_url;
                    $order_stripe->save();
                }

            } catch (\Exception $e) {
                // dd($e);
                return redirect()->back()->withErrors('Error creating PayPal order.');
            }

            return redirect($redirect_url); // Redirect to PayPal for payment approval
        }


        return redirect($redirect_url);
    }

    public function render()
    {
        return view(
            'livewire.checkout-page',
            [
                'order_settings' => $this->settings
            ]
        );
    }
}
