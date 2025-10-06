<?php

namespace App\Livewire\Skills;

use Livewire\Component;
use App\Models\Skill;

class IndexSkill extends Component
{


public $name;
public $score;



public function delete($id){

    $skill = Skill::findOrFail($id);
    $skill->delete();


    session()->flash('success' , 'Skill Deleted Successfully');


}









    public function render()
    {
        return view('livewire.skills.index-skill' , [
            'skills'=>Skill::paginate(25),
        ]);
    }
}
