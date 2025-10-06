<?php

namespace App\Livewire\Education;

use Livewire\Component;
use App\Models\Education;

class CreateEducation extends Component
{

    public $name;
    public $body;
    public $startDate;


    public function save()
    {
        $this->validate([
            'name'=>'required|string',
            'body'=>'required|string',
            'startDate'=>'required',
        ]);

        Education::create([
            'name'=>$this->name,
            'body'=>$this->body,
            'startDate'=>$this->startDate,

        ]);


        return redirect()->route('education.index')->with('success' , 'Education Added Successflly');
    }






    public function render()
    {
        return view('livewire.education.create-education');
    }
}
