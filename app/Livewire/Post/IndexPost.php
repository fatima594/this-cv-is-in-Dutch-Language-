<?php

namespace App\Livewire\Post;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Post;

class IndexPost extends Component
{

    use WithPagination;


    public $title = "Index Page post";
    public $body ;
    public $image;


    public function delete($id)
{
    $post = Post::findOrFail($id);
    $post->delete();

    // رسالة نجاح فورًا داخل Livewire
    session()->flash('success', 'Post Deleted successfully');
}



    public function render()
    {

        return view('livewire.post.index-post' , [
                'posts' => Post::paginate(25),
        ]);
    }
}
