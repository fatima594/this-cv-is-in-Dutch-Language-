<?php

namespace App\Livewire\Skills;

use Livewire\Component;
use App\Models\Skill;

class CreateSkill extends Component
{

public $name;
public $score;


public function save(){
       $this->validate([
        'name'=>'required|string|min:3|max:255',
        'score'=>'required|integer',

       ]);


       Skill::create([
        'name'=>$this->name,
        'score'=>$this->score,
       ]);


       return redirect()->route('skill.index')->with('success' , 'Skill Added Successfully');
}





    public function render()
    {
        return view('livewire.skills.create-skill');
    }
}
