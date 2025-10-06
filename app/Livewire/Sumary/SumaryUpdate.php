<?php

namespace App\Livewire\Sumary;

use Livewire\Component;
use App\Models\Sumary;

class SumaryUpdate extends Component
{

    public $name;
    public $body;
    public $email;
    public $phone;
    public $sumaryId;


    public function mount(Sumary $sumary)

    {
        $this->sumaryId = $sumary->id;
        $this->name = $sumary->name;
        $this->body = $sumary->body;
        $this->email = $sumary->email;
        $this->phone = $sumary->phone;

    }


    public function save()
    {
        $this->validate([
            'name'=>'required|string',
            'body'=>'required|string',
            'email'=>'required',
            'phone'=>'required'
        ]);


        $sumary = Sumary::findOrFail($this->sumaryId);

        $sumary->id = $this->sumaryId;
        $sumary->name = $this->name;
        $sumary->body = $this->body;
        $sumary->email = $this->email;
        $sumary->phone = $this->phone;



        $sumary->save();

        return redirect()->route('sumary.index')->with('success' , 'Sumary Updated Successfully');
    }


















    public function render()
    {
        return view('livewire.sumary.sumary-update');
    }
}
