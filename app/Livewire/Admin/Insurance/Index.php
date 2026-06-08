<?php

namespace App\Livewire\Admin\Insurance;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Insurance')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.' . strtolower('Insurance') . '.index');
    }
}