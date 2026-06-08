<?php

namespace App\Livewire\Admin\Payments;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Payments')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.' . strtolower('Payments') . '.index');
    }
}