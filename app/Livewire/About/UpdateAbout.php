<?php

namespace App\Livewire\About;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\About;
use Illuminate\Support\Facades\Storage;


class UpdateAbout extends Component
{

  use WithFileUploads;

  public $aboutId;
  public $title;
  public $name;
  public $body;
  public $image;
  public $currentImage;

  public function mount(About $about)
{
    $this->aboutId = $about->id;
    $this->title= $about->title;
    $this->name = $about->name;
    $this->body = $about->body;
    $this->currentImage = $about->image;

}

public function save()
{
    $this->validate([
        'title'=>'required|string|min:3|max:50',
        'name'=>'required|string|min:3|max:50',
        'body'=>'required',
        'image'=>'required|image|max:2048',

    ]);

    $about = About::findOrFail($this->aboutId);
    
    $about->title= $this->title;
    $about->name = $this->name;
    $about->body = $this->body;

    if($this->image){
        if($about->image && Storage::disk('public')->exists($about->image)){
            Storage::disk('public')->delete($about->image);
        }

        $about->image  = $this->image->store('about' , 'public');
    }

    $about->save();

    session()->flash('success' , 'About Updated Successfully');

}









    public function render()
    {
        return view('livewire.about.update-about');
    }
}
