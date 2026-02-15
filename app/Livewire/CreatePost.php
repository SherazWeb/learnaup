<?php

namespace App\Livewire;

use App\Models\Post;
use Filament\Forms\Set;
use Livewire\Component;
use Filament\Forms\Form;
use Illuminate\Support\Str;
use Illuminate\Contracts\View\View;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Concerns\InteractsWithForms;
use Carbon\Carbon;

class CreatePost extends Component implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Post Info')
                    ->schema([
                        TextInput::make('title')
                            ->label('Post Title')
                            ->required()
                            ->maxLength(55)
                            ->live(onBlur: true)
                            ->placeholder('Enter a catchy title...')
                            ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),

                        TextInput::make('slug')
                            ->label('Post Slug')
                            ->helperText('Generated automatically')
                            ->hidden()
                            ->dehydrated(),

                        RichEditor::make('content') // renamed to "content"
                            ->label('Write your post')
                            ->required()
                            ->placeholder('What’s on your mind? Share your thoughts...')
                            ->columnSpanFull(),
                    ]),

                Section::make('Category & Media')
                    ->description('Choose a category and (optionally) add an image/video.')
                    ->schema([
                        Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->required()
                            ->preload()
                            ->searchable(),

                        FileUpload::make('media')
                            ->label('Upload Media')
                            ->image()
                            ->disk('uploads')
                            ->maxSize(2048)
                            ->nullable(),
                    ])
                    ->columns(2), // category + media in one row
            ])
            ->statePath('data')
            ->model(Post::class);
    }


    public function create(): void
{
    $data = $this->form->getState(); // Get form data

    $data['user_id'] = auth()->id();
    $data['published_at'] = Carbon::now();

    $post = Post::create($data); // Save post

    // Save the relationships from the form to the post after it is created.
    $this->form->model($post)->saveRelationships();

    // ✅ Award points for creating a post
    awardPoints(auth()->user(), 10, 'post_created', 'User created a new post.');

    $this->redirect('/');
}


    public function render(): View
    {
        return view('livewire.create-post');
    }
}
