<?php

namespace App\Livewire\Admin\Notifications;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Notifications')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.' . strtolower('Notifications') . '.index');
    }
}