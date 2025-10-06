<?php

namespace App\Livewire\Education;

use Livewire\Component;
use App\Models\Education;

class UpdateEducation extends Component
{


    public $name;
    public $body;
    public $startDate;
    public $educationId;


    public function mount(Education $education)
    {
        $this->educationId = $education->id;
        $this->name = $education->name;
        $this->body = $education->body;
        $this->startDate = $education->startDate;
    }


    public function save()
    {
        $this->validate([
            'name'=>'required|string',
            'body'=>'required|string',
            'startDate'=>'required'
        ]);

        $education = Education::findOrFail($this->educationId);
        $education->name = $this->name;
        $education->body = $this->body;
        $education->startDate = $this->startDate;


        $education->save();

        session()->flash('success' , 'Education Updated Successfully');
    }





    public function render()
    {
        return view('livewire.education.update-education');
    }
}
