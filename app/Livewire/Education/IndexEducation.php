<?php

namespace App\Livewire\Education;

use Livewire\Component;
use App\Models\Education;

class IndexEducation extends Component
{

    public $name;
    public $body;
    public $startDate;


    public function delete($id)
    {
        $education= Education::findOrFail($id);
        $education->delete();

        session()->flash('success' , 'Education Delated Successfully');
    }





    public function render()
    {
        return view('livewire.education.index-education' , [
            "educations" =>Education::paginate(25),
        ]);
    }
}
