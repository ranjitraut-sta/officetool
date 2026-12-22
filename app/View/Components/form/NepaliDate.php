<?php

namespace App\View\Components\Form;

use Illuminate\View\Component;

class NepaliDate extends Component
{
    public $id;
    public $name;
    public $label;
    public $value;
    public $placeholder;
    public $required;

    public function __construct($name, $label = '', $value = '', $placeholder = '', $required = false, $id = null)
    {
        $this->name = $name;
        $this->label = $label;
        $this->value = old($name, $value);
        $this->placeholder = $placeholder ?: 'Select Nepali Date';
        $this->required = $required;
        $this->id = $id ?? $name; // fallback id
    }

    public function render()
    {
        return view('components.form.nepali-date');
    }
}
