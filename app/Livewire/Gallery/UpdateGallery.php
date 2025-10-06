<?php

namespace App\Livewire\Gallery;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Gallery;
use Illuminate\Support\Facades\Storage;


class UpdateGallery extends Component
{

    use WithFileUploads;

    public $name;
    public $image;
    public $galleryId;
    public $currentImage;

    public function mount(Gallery $gallery )
    {
       $this->galleryId = $gallery->id;
       $this->name = $gallery->name;
       $this->currentImage = $gallery->image;

    }


    public function save()
    {
        $this->validate([
            'name'=>'required|string|min:3|max:255',
            'image'=>'required|image|max:2048',
        ]);

        $gallery = Gallery::findOrFail($this->galleryId);

        $gallery->name = $this->name;
        if($this->image){
            if($gallery->image && Storage::disk('public')->exists($gallery->image)){
                Storage::disk('public')->delete($gallery->image);
            }

            $gallery->image= $this->image->store('gallery' , 'public');
        }

        $gallery->save();

        session()->flash('success' , 'Your Gallery Updated Successfully');
    }
















    public function render()
    {
        return view('livewire.gallery.update-gallery');
    }
}
