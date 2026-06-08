<?php

namespace App\Livewire\Admin\Reports;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Reports')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.' . strtolower('Reports') . '.index');
    }
}