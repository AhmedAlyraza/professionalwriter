<?php

namespace App\Livewire\Partials;

use App\Models\ServiceCategory;
use Livewire\Component;

class Footer extends Component
{
    public $testimonials = [
        ['text' => "I was struggling to meet the deadline for my essay, but the team at Professional Writer UK delivered a well-researched and perfectly written piece ahead of time. Their service is professional, and their support team is incredibly responsive. Highly recommend!", "author" => "Emily Thompson, London, UK"],
        ["text" => "The dissertation writing service exceeded my expectations! They provided in-depth research, clear analysis, and impeccable formatting. Thanks to their expertise, I was able to submit my dissertation confidently.", "author" => "James Patel, Sydney, Australia"],
        ["text" => "Balancing work and studies was becoming overwhelming, but Professional Writer UK's coursework writing service saved me. The content was accurate, well-structured, and tailored to my specific requirements. Truly a lifesaver!", "author" => "Sophia Martinez, Toronto, Canada"],
        ["text" => "Their assignment writing service was a game-changer for me. The attention to detail and quality of work were outstanding. I received excellent grades and will definitely use their service again!", "author" => "Liam Anderson, New York, USA"],
        ["text" => "I was amazed at the transformation of my CV. It went from being just a list of roles to a compelling document that highlighted my skills and achievements. I landed my dream job thanks to Professional Writer UK!", "author" => "Olivia Brown, Birmingham, UK"],
        ["text" => "Writing a cover letter always felt daunting until I used their service. They crafted a personalized and engaging cover letter that perfectly complemented my CV. I felt confident during my job application process!", "author" => "Noah Wilson, Melbourne, Australia"],
    ];

    public function render()
    {
        $categories = ServiceCategory::get();
        $settings = setting();

        return view('livewire.partials.footer', [
            'categories' => $categories,
            'settings' => $settings
        ]);
    }
}
