<?php

namespace App\Livewire\Admin\Enumerators;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Enumerators')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.' . strtolower('Enumerators') . '.index');
    }
}