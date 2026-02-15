<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;

class CategoryPosts extends Component
{
    use WithPagination;

    public $category;
    public $perPage = 5;

    // Mount method to load the category by slug and fetch posts based on that category
    public function mount($slug)
    {
        $this->category = Category::where('slug', $slug)->firstOrFail(); // Retrieve category by slug
    }

    // Method to load more posts
    public function loadMore()
    {
        $this->perPage += 5;
    }

    // Render the component view with the posts for the category
    public function render()
    {
        // Fetch posts filtered by the category
        $posts = Post::where('category_id', $this->category->id)
                     ->latest()
                     ->paginate($this->perPage);

        return view('livewire.category-posts', [
            'category' => $this->category,
            'posts' => $posts
        ]);
    }
}
