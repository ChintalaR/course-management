<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Card extends Component
{
    /**
     * Create a new component instance.
     */
    public $id, $title, $description, $duration, $teacher, $enrollment,$enrolledAt;
    public function __construct($id =null, $title =null, $description =null, $duration =null, $teacher =null, $enrollment =null, $enrolledAt=null)
    {
        $this->id=$id;
        $this->title=$title;
        $this->description=$description;
        $this->duration=$duration;
        $this->teacher=$teacher;
        $this->enrollment=$enrollment;
        $this->enrolledAt=$enrolledAt;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.card');
    }
}
