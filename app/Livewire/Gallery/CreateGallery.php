<?php

namespace App\Livewire\Gallery;

use App\Models\Gallery;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class CreateGallery extends Component
{

use WithFileUploads;

public $name;
public $image;


public function save(){

    $this->validate([
        'name'=>'required|string|min:3|max:255',
        'image'=>'required|image|max:2048'
    ]);

    $imagePath = $this->image->store('gallery' , 'public');

    Gallery::create([
        'name'=>$this->name,
        'image'=>$imagePath,
    ]);

    return redirect()->route('gallery.index')->with('success' , 'Gallery Added Successfully');
}


    public function render()
    {
        return view('livewire.gallery.create-gallery');
    }
}
