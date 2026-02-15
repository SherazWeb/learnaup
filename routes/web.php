<?php

use App\Models\Event;
use App\Livewire\Home;
use App\Livewire\CreateEvent;
use App\Livewire\EditPost;
use App\Livewire\QueryAnswer;
use App\Livewire\Events;
use App\Livewire\PostPage;
use App\Livewire\QueryList;
use App\Livewire\CreatePost;
use App\Livewire\TaskProgress;
use Illuminate\Support\Facades\Route;
use App\Livewire\Task as LivewireTask;
use App\Http\Middleware\CheckTechProfile;
use App\Http\Controllers\StudentController;
use App\Livewire\Books;
use App\Livewire\CategoryPosts;
use App\Livewire\LiveSession;
use App\Livewire\Quiz;
use App\Livewire\QuizAttempt;
use App\Livewire\QuizPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/', Home::class)->name('home')->middleware(['auth', 'verified']);
Route::get('/books', Books::class)->name('books')->middleware(['auth', 'verified']);

Route::get('/quiz', QuizPage::class)->middleware(['auth', 'verified', 'techProfile']);
Route::get('/quiz/attempt/{quiz}', QuizAttempt::class)->name('quiz.attempt');

Route::post('/quiz/save-progress', function (Request $request) {
    $attempt = App\Models\QuizAttempt::where([
        'user_id' => Auth::id(),
        'quiz_id' => $request->quiz_id,
        'completed' => false
    ])->first();

    if ($attempt) {
        $attempt->update([
            'current_question' => $request->current_question,
            'score' => $request->score,
            'question_start_time' => $request->question_start_time,
        ]);
    }

    return response()->json(['success' => true]);
})->name('quiz.save-progress');

Route::get('/posts/create', CreatePost::class)->middleware(['auth', 'verified', 'techProfile']);
Route::get('/posts/{post}', PostPage::class)
    ->name('posts.show')
    ->middleware('auth');

Route::get('posts/edit-post/{post}', EditPost::class)->name('edit-post')->middleware(['auth', 'verified', 'techProfile']);

Route::get('/categories/{slug}', CategoryPosts::class)->name('category.filter')->middleware(['auth', 'verified', 'techProfile']);


// activity
Route::get('student/activity', LivewireTask::class)->middleware(['auth', 'verified', 'techProfile']);
Route::get('student/progress', TaskProgress::class)->middleware(['auth', 'verified', 'techProfile']);
Route::view('student/profile', 'student.profile')->name('techProfile.create')->middleware(['auth', 'verified']);
Route::post('student/profile', [StudentController::class, 'createTechProfile'])->middleware(['auth', 'verified']);
Route::get('student/{techProfile}', [StudentController::class, 'show'])->name('techProfile.show')->middleware(['auth', 'verified', 'techProfile']);
Route::get('student/{techProfile}/edit', [StudentController::class, 'edit'])->middleware(['verified', 'auth'])->name('techProfile.edit')->middleware(['auth', 'verified', 'techProfile']);
Route::put('student/{techProfile}', [StudentController::class, 'update'])->middleware(['verified', 'auth'])->name('techProfile.update')->middleware(['auth', 'verified', 'techProfile']);

// queries
Route::get('/queries', QueryList::class)->name('queries.index');
Route::get('/query/{queryId}/answer', QueryAnswer::class)->name('query.answer')->middleware(['auth', 'verified', 'techProfile']);

Route::get('/events', Events::class)->middleware(['auth', 'verified']);
Route::get('event/create', CreateEvent::class)->middleware(['auth', 'verified', 'techProfile']);
Route::get('/event/{event}', function(Event $event) {
    return view('event', [
        'event' => $event
    ]);
});

Route::get('/session', LiveSession::class);