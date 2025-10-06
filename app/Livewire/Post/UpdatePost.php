<?php

namespace App\Livewire\Post;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;


class UpdatePost extends Component
{
    use WithFileUploads;

public $postId;
public $title;
public $body;
public $image;
public $currentImage;


public function mount(Post $post)
{
    $this->postId = $post->id;
    $this->title  = $post->title;
    $this->body   = $post->body;
    $this->currentImage = $post->image; // تخزين الصورة القديمة

}


public function save()
{
    $this->validate([
        'title' => 'required',
        'body'  => 'required|min:3|max:255',
        'image' => 'nullable|image|max:2048',
    ]);

    $post = Post::findOrFail($this->postId);

    $post->title = $this->title;
    $post->body  = $this->body;

   if ($this->image) {
    if ($post->image && Storage::disk('public')->exists($post->image)) {
        Storage::disk('public')->delete($post->image);
    }

    $post->image = $this->image->store('posts', 'public');
}


    $post->save();

    return redirect()->route('post.index')->with('success' , 'Skill Updated Successfully');

}




    public function render()
    {
        return view('livewire.post.update-post');
    }
}
