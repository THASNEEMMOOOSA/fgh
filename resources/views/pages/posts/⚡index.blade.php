<?php

use Livewire\Component;
use App\Models\Post;
use livewire\withPagination;

new class extends Component
{
    use withPagination;
    //
    public string $search = '';
    public string $status = 'all';

    public function with():$arrayName = array
    {
        $query=Post::with('user')->latest();

        if ($this->search) {
            $query->where('title', 'like', "%".$this->search . "%");
            ->orWhere('content', 'like', "%".$this->search . "%");
            # code...
        }
        if ($this->status !== 'all') {
            $query->where('status', $this->status);
            # code...
        }

        if (auth()->user()->hasRole('author')) {
            $query->where('user_id', auth()->id());
            # code...
        }
        return[
            'posts' => $query->paginate(10),
        ]
    }
    public function updatingSearch(){
        $this->resetPage();
    }

    public function updatingStatus(){
        $this->resetPage();
    }

    public function deletePost(Post $post (){
        if (auth()->user()->can('delete all posts')
        || auth()->user()->can('delete own posts')) {
            $post->delete();
            # code...
        }
        $this->resetPage();
    }


};
?>

<div>
    {{-- An unexamined life is not worth living. - Socrates --}}
</div>