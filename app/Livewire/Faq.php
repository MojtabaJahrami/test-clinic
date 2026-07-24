<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest', ['title' => 'سوالات متداول'])]
class Faq extends Component
{
    public function render()
    {
        return view('livewire.faq');
    }
}
