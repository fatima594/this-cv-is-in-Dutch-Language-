<?php

namespace App\Livewire\Experience;

use App\Models\Experience;
use Livewire\Component;

class CreateExperience extends Component
{

    public $title;
    public $start_date;
    public $body;


    public function save(){

        $this->validate([
            'title'=>'required|string',
            'start_date'=>'required|date',
            'body'=>'required|string'
        ]);


        Experience::create([
           'title'=>$this->title,
           'start_date'=>$this->start_date,
           'body'=>$this->body,
        ]);

        return redirect()->route('experience.index')->with('success' , 'Experience Added Successfully');
    }




    public function render()
    {
        return view('livewire.experience.create-experience');
    }
}
