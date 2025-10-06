<?php

namespace App\Livewire\Experience;

use App\Models\Experience;
use Livewire\Component;

class UpdateExperience extends Component
{

public $title;
public $start_date;
public $body;
public $experienceId;



public function mount(Experience $experience)
{
    $this->experienceId = $experience->id;
    $this->title = $experience->title;
    $this->start_date = $experience->start_date;
    $this->body = $experience->body;
}


public function save()
{
    $this->validate([
         'title'=>'required|string',
            'start_date'=>'required|date',
            'body'=>'required|string'

    ]);


    $experience= Experience::findOrFail($this->experienceId);
    $experience->title = $this->title;
    $experience->start_date = $this->start_date;
    $experience->body = $this->body;


    $experience->save();


    session()->flash('success' , 'Experience Updated Successfully');
}



    public function render()
    {
        return view('livewire.experience.update-experience');
    }
}
