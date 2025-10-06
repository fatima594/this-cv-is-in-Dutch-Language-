<?php

namespace App\Livewire\Sumary;

use App\Models\Sumary;
use Livewire\Component;

class SumaryCreate extends Component
{


    public $name;
    public $body;
    public $email;
    public $phone;



    public function save(){
        $this->validate([
            'name'=>'required|string|min:3|max:255',
            'email'=>'required',
            'body'=>'required|string|min:50|max:355',
            'phone'=>'required'
        ]);


        Sumary::create([
           'name'=>$this->name,
           'body'=>$this->body,
           'email'=>$this->email,
           'phone'=>$this->phone,

        ]);


        return redirect()->route('sumary.index')->with('success' , 'Sumery Added Successfully');
    }

























    public function render()
    {
        return view('livewire.sumary.sumary-create');
    }
}
