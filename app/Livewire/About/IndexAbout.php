<?php

namespace App\Livewire\About;

use App\Models\About;
use Livewire\WithFileUploads;
use Livewire\Component;

class IndexAbout extends Component
{
    use WithFileUploads;


public $title;
public $name;
public $body;
public $image;

public function delete($id){
    $about = About::findOrFail($id);
    $about->delete();

    session()->flash('success' , 'About Deleted Successfully');
}


    public function render()
    {
        return view('livewire.about.index-about' , [
            'abouts'=>About::paginate(25),
        ]);
    }
}
