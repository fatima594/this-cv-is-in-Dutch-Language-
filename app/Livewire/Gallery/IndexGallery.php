<?php

namespace App\Livewire\Gallery;

use App\Models\Gallery;
use Livewire\Component;
use Livewire\WithFileUploads;


class IndexGallery extends Component
{
use WithFileUploads;

public $name;
public $image;

public function delete($id){

    $gallery= Gallery::findOrFail($id);

    $gallery->delete();

    session()->flash('success' , 'Gallery Deleted Successfully');
}




    public function render()
    {
        return view('livewire.gallery.index-gallery' , [
            'galleries' =>  Gallery::paginate(25),
        ]);
    }
}
