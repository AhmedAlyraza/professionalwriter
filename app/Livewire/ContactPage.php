<?php

namespace App\Livewire;

use App\Mail\Contact;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Component;

#[Title('Contact')]

class ContactPage extends Component
{
    public $name, $email, $phone, $subject, $content;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'phone' => 'nullable|max:20',
        'subject' => 'nullable|string|max:255',
        'content' => 'required|string',
    ];


    public function contactform(){
        $this->validate();

        $contact = [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'subject' => $this->subject,
            'content' => $this->content
        ];

        try {
            Mail::to(config('app.admin_email'))->send(new Contact($contact));

            // Set a success message
            session()->flash('success', 'Your message has been sent successfully!');
            $this->reset();
        } catch (\Exception $e) {
            // Handle errors if needed
            session()->flash('error', 'Failed to send your message. Please try again later.');
        }
    }

    public function render()
    {
        return view('livewire.contact-page');
    }
}