<?php

namespace App\Livewire\Post;

use App\Models\Post;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreatePost extends Component
{
      use WithFileUploads;

 public $title;
 public $body;
 public $image;


 public function save(){


    $this->validate([
       'title'=>'required|string|min:3|max:255',
       'body'  => 'required|string',
       'image' => 'required|image|max:2048', // 2MB max
    ]);
    $imagePath = $this->image->store('image' , 'public');


    Post::create([
        'title'=>$this->title,
        'body'=>$this->body,
        'image'=>$imagePath,
    ]);

    return redirect()->route('admin.post.index')->with('success', 'Post Added successfully ');
 }






    public function render()
    {
        return view('livewire.post.create-post');
    }
}
