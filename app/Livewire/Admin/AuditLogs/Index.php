<?php

namespace App\Livewire\Admin\AuditLogs;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Audit Logs')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.' . strtolower('AuditLogs') . '.index');
    }
}