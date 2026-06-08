<?php

namespace App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Component;

class Placeholder extends Component
{
    public string $pageTitle = 'Coming Soon';

    #[Layout('layouts.admin')]
    public function render()
    {
        return view('livewire.admin.placeholder')
            ->title($this->pageTitle);
    }
}
