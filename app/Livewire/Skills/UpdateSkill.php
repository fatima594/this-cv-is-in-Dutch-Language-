<?php

namespace App\Livewire\Skills;

use Livewire\Component;
use App\Models\Skill;

class UpdateSkill extends Component
{

public $name;
public $score;
public $skillId;



public function mount(Skill $skill){

    $this->skillId = $skill->id;
    $this->name = $skill->name;
    $this->score = $skill->score;
}


public function save(){

    $this->validate([
        'name'=>'required|string|min:3|max:50',
        'score'=>'required|integer'
    ]);

  $skill = Skill::findOrFail($this->skillId);
    $skill->name = $this->name;
    $skill->score = $this->score;


$skill->save();

return redirect()->route('skill.index')->with('success' , 'SkillUpdated Successfully');
}







    public function render()
    {
        return view('livewire.skills.update-skill');
    }
}
