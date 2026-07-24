<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest', ['title' => 'تماس با ما'])]
class Contact extends Component
{
    public string $name = '';
    public string $email = '';
    public string $mobile = '';
    public string $subject = '';
    public string $message = '';

    public function submit(): void
    {
        $this->validate([
            'name'    => 'required|string|min:3',
            'email'   => 'required|email',
            'mobile'  => 'required|string|min:10',
            'subject' => 'required|string|min:3',
            'message' => 'required|string|min:10',
        ]);

        // ارسال به ایمیل مدیر یا ذخیره در دیتابیس
        session()->flash('success', 'پیام شما با موفقیت ارسال شد.');
        $this->reset(['name', 'email', 'mobile', 'subject', 'message']);
    }

    public function render()
    {
        return view('livewire.contact');
    }
}
