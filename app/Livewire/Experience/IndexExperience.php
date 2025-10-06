<?php

namespace App\Livewire\Experience;

use App\Models\Experience;
use Livewire\Component;

class IndexExperience extends Component
{


    public $title;
    public $start_date;
    public $body;



    public function delete($id)
    {
        $experience = Experience::findOrFail($id);
        $experience->delete();

        session()->flash('success' , 'Experience Deleted Successfully');
    }





    public function render()
    {
        return view('livewire.experience.index-experience' , [
            "experiences"=>Experience::paginate(25),
        ]);
    }
}
