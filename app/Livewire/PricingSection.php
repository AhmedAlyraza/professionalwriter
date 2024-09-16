<?php

namespace App\Livewire;

use Exception;
use Illuminate\Support\Facades\Http;
use Livewire\Component;

class PricingSection extends Component
{
    public $settings;
    public $type_of_paper;
    public $type_of_service;
    public $no_of_pages = 1;
    public $premium = 0;
    public $standard = 0;


    public $user_currency = "GBP";
    public $exchange_api_response = null;
    public $exchange_amount = 1;

    public function mount(){
        $this->settings = setting();
        $this->type_of_paper = $this->settings['type_of_paper']["items"][0]['title'];
        $this->type_of_service = $this->settings['type_of_service']["items"][0]['title'];
        $this->field_change();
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


    public function field_change(){
        $settings = $this->settings;
        $this->premium =+ $settings["quality_level"]["items"][0]['price'];

        $this->standard =+ $settings["quality_level"]["items"][1]['price'];

        // Type Of Paper
        if($this->type_of_paper != null){
            $items = $settings["type_of_paper"]["items"];
            $index = array_search($this->type_of_paper, array_column($items, 'title'));
            $this->premium += $items[$index]['price'];
            $this->standard += $items[$index]['price'];
        }

        // Type Of service
        if($this->type_of_service != null){
            $items = $settings["type_of_service"]["items"];
            $index = array_search($this->type_of_service, array_column($items, 'title'));
            $this->premium += $items[$index]['price'];
            $this->standard += $items[$index]['price'];
        }

        // No of Pages
        // dd($this->no_of_pages);
        if( $this->no_of_pages != null){
            $pages = $this->no_of_pages;
            $this->premium = $this->premium * $pages;
            $this->standard = $this->standard * $pages;
        }

    }

    public function render()
    {
        return view('livewire.pricing-section',
    [
        'settings' => $this->settings,
        'premium' => $this->premium,
        'standard' => $this->standard
    ]);
    }
}