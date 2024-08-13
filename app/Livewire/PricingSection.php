<?php

namespace App\Livewire;

use Livewire\Component;

class PricingSection extends Component
{
    public $settings;
    public $type_of_paper;
    public $type_of_service;
    public $no_of_pages = 1;
    public $premium = 0;
    public $standard = 0;

    public function mount(){
        $this->settings = setting();
        $this->type_of_paper = $this->settings['type_of_paper']["items"][0]['title'];
        $this->type_of_service = $this->settings['type_of_service']["items"][0]['title'];
        $this->field_change();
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