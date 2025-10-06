<?php

namespace App\Livewire\Sumary;

use Livewire\Component;
use App\Models\Sumary;

class SumaryIndex extends Component
{



    public $name;
    public $body;
    public $email;
    public $phone;


    public function delete($id)

     {
       $sumary = Sumary::findOrFail($id);

       $sumary->delete();



       session()->flash('success' , 'Sumary Deleted Successfully');
     }













    public function render()
    {
        return view('livewire.sumary.sumary-index' , [
            "sumaries"=>Sumary::paginate(25),
        ]);
    }
}
