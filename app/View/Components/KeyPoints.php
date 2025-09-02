<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class KeyPoints extends Component
{
    public $word1;
    public $datato;
    /**
     * Create a new component instance.
     */
    public function __construct($word1,$datato)
    {
        $this->word1 = $word1;
        $this->datato = $datato;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.key-points');
    }
}
