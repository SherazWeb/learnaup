<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Query;
use App\Models\Category;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class QueryList extends Component
{
    use WithPagination;

    // Filters
    public $filterUnanswered = false;
    public $filterCategory = null;
    
    // Delete confirmation
    public $confirmingDelete = null;

    // Form fields
    public $title;
    public $body;
    public $category_id;

    // Persist filters in URL
    protected $queryString = [
        'filterUnanswered' => ['except' => false],
        'filterCategory' => ['except' => '']
    ];

    protected $rules = [
        'title'       => 'required|string|min:5|max:255',
        'body'        => 'required|string|min:10|max:2000',
        'category_id' => 'required|exists:categories,id',
    ];

    // Reset pagination when filters change
    public function updated($property)
    {
        if (in_array($property, ['filterUnanswered', 'filterCategory'])) {
            $this->resetPage();
        }
    }

    public function postQuery()
    {
        $this->validate();

        $query = Query::create([
            'user_id'     => auth()->id(),
            'title'       => $this->title,
            'body'        => $this->body,
            'category_id' => $this->category_id,
        ]);

        // ✅ Add points for posting a query
        $user = Auth::user();
        $user->increment('points', 5); // +5 points per query

        session()->flash('message', 'Query posted successfully (+5 pts).');

        // Reset form fields
        $this->reset(['title', 'body', 'category_id']);
        
        // Reset to first page to show the new query
        $this->resetPage();
    }

    public function confirmDelete($queryId)
    {
        $this->confirmingDelete = $queryId;
    }

    public function cancelDelete()
    {
        $this->confirmingDelete = null;
    }

    public function deleteQuery($queryId)
    {
        $query = Query::findOrFail($queryId);

        if ($query->user_id === auth()->id()) {
            $query->delete();

            // ✅ Deduct points when user deletes their own query
            $user = Auth::user();
            $user->decrement('points', 5); // -5 points for deletion

            session()->flash('message', 'Query deleted successfully (-5 pts).');
            $this->confirmingDelete = null;
            
            // Reset to first page if current page becomes empty
            if ($this->queries->isEmpty() && $this->page > 1) {
                $this->resetPage();
            }
        } else {
            session()->flash('error', 'You are not authorized to delete this query.');
            $this->confirmingDelete = null;
        }
    }

    public function resetFilters()
    {
        $this->filterUnanswered = false;
        $this->filterCategory = null;
        $this->resetPage();
    }

    public function hasActiveFilters()
    {
        return $this->filterUnanswered || $this->filterCategory;
    }

    public function render()
    {
        $queries = Query::with(['user', 'answers.user', 'category'])
            ->when($this->filterUnanswered, function ($query) {
                return $query->doesntHave('answers');
            })
            ->when($this->filterCategory, function ($query) {
                return $query->where('category_id', $this->filterCategory);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        $categories = Category::all();

        return view('livewire.query-list', [
            'queries'    => $queries,
            'categories' => $categories,
        ]);
    }
}
