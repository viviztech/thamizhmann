<?php

namespace App\Livewire\Frontend;

use App\Models\Subscriber;
use Livewire\Component;

class NewsletterSignup extends Component
{
    public string $email = '';
    public string $name = '';
    public bool $subscribed = false;
    public string $error = '';

    public function subscribe(): void
    {
        $this->validate([
            'email' => 'required|email',
            'name' => 'nullable|string|max:100',
        ]);

        if (Subscriber::where('email', $this->email)->exists()) {
            $this->error = 'இந்த மின்னஞ்சல் ஏற்கனவே பதிவு செய்யப்பட்டுள்ளது.';
            return;
        }

        Subscriber::create([
            'email' => $this->email,
            'name' => $this->name,
            'status' => 'active',
            'source' => 'web',
            'subscribed_at' => now(),
        ]);

        $this->subscribed = true;
        $this->email = '';
        $this->name = '';
        $this->error = '';
    }

    public function render()
    {
        return view('livewire.frontend.newsletter-signup');
    }
}
