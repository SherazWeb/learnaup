<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;

class Books extends Component
{
    use WithPagination;

    public $search = '';
    public $category = '';
    public $readBooks = 3;
    public $wishlistCount = 5;
    public $readingGoal = 60;

    // Sample books data (in real app, this would come from database)
    public function getBooksProperty()
    {
        $books = [
            [
                'id' => 1,
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'category' => 'personal-growth',
                'rating' => 4.8,
                'difficulty' => 1,
                'pages' => 320,
                'key_takeaways' => [
                    'Build systems, not just set goals',
                    '1% improvement every day compounds',
                    'Environment design beats willpower'
                ]
            ],
            [
                'id' => 2,
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'category' => 'programming',
                'rating' => 4.7,
                'difficulty' => 3,
                'pages' => 464,
                'key_takeaways' => [
                    'Write code that is easy to read',
                    'Meaningful names and small functions',
                    'Test-driven development principles'
                ]
            ],
            [
                'id' => 3,
                'title' => 'The Pragmatic Programmer',
                'author' => 'David Thomas & Andrew Hunt',
                'category' => 'programming',
                'rating' => 4.6,
                'difficulty' => 2,
                'pages' => 352,
                'key_takeaways' => [
                    'DRY principle (Don\'t Repeat Yourself)',
                    'Learn one new language each year',
                    'Invest in your knowledge portfolio'
                ]
            ],
            [
                'id' => 4,
                'title' => 'Deep Work',
                'author' => 'Cal Newport',
                'category' => 'personal-growth',
                'rating' => 4.5,
                'difficulty' => 2,
                'pages' => 304,
                'key_takeaways' => [
                    'Focus without distraction is valuable',
                    'Schedule deep work sessions',
                    'Embrace boredom and quit social media'
                ]
            ],
            // [
            //     'id' => 5,
            //     'title' => 'The Alchemist',
            //     'author' => 'Paulo Coelho',
            //     'category' => 'fiction',
            //     'rating' => 4.5,
            //     'difficulty' => 1,
            //     'pages' => 208,
            //     'key_takeaways' => [
            //         'Follow your personal legend',
            //         'The journey matters more than destination',
            //         'Listen to your heart'
            //     ]
            // ],
            // [
            //     'id' => 6,
            //     'title' => 'Zero to One',
            //     'author' => 'Peter Thiel',
            //     'category' => 'business',
            //     'rating' => 4.4,
            //     'difficulty' => 2,
            //     'pages' => 224,
            //     'key_takeaways' => [
            //         'Build monopolies through innovation',
            //         'Start small and dominate a market',
            //         'The next Bill Gates won\'t build an OS'
            //     ]
            // ]
        ];

        // Filter books based on search and category
        return collect($books)
            ->when($this->search, function ($collection) {
                return $collection->filter(function ($book) {
                    return str_contains(strtolower($book['title']), strtolower($this->search)) ||
                           str_contains(strtolower($book['author']), strtolower($this->search)) ||
                           str_contains(strtolower($book['category']), strtolower($this->search));
                });
            })
            ->when($this->category, function ($collection) {
                return $collection->where('category', $this->category);
            });
    }

    // public function markAsRead($bookId)
    // {
    //     // In real app: update database
    //     $this->readBooks++;
    //     $this->readingGoal = min(100, $this->readingGoal + 10);
        
    //     // Show success message
    //     $this->dispatch('notify', message: 'Book marked as read! Keep going!');
    // }

    // public function addToWishlist($bookId)
    // {
    //     // In real app: add to wishlist in database
    //     $this->wishlistCount++;
        
    //     // Show success message
    //     $this->dispatch('notify', message: 'Book added to your wishlist!');
    // }

    public function render()
    {
        return view('livewire.books', [
            'books' => $this->books
        ]);
    }
}