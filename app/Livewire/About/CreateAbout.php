<?php

namespace App\Livewire\About;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\About;

class CreateAbout extends Component
{
use WithFileUploads;


public $title;
public $name;
public $body;
public $image;


public function save(){

    $this->validate([
        'title'=>'required|string|min:3|max:50',
        'name'=>'required|string|min:3|max:255',
        'body'=>'required|string',
        'image'=>'required|image|max:2048'
    ]);
     $imagePath= $this->image->store('about' , 'public');

         About::create([
        'title'=>$this->title,
        'name'=>$this->name,
        'body'=>$this->body,
        'image'=>$imagePath
    ]);

    return redirect()->route('about.index')->with('success' , 'About Added Successfully');
}




    public function render()
    {
        return view('livewire.about.create-about');
    }
}
