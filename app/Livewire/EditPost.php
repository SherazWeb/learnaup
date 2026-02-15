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
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Concerns\InteractsWithForms;
use Carbon\Carbon;

class EditPost extends Component implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];
    public Post $post;

    public function mount(): void
    {
        $this->form->fill($this->post->toArray());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Titles')
                    ->schema([
                        TextInput::make('title')
                            ->label('Post Title')
                            ->required()
                            ->maxLength(55)
                            ->live(onBlur: true)
                            ->placeholder('Enter Post Title')
                            ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),
                        TextInput::make('slug')
                            ->label('Post Slug')
                            ->helperText('Slug Generated Automatically')
                            ->disabled()
                            ->dehydrated(),
                        TextInput::make('id')
                            ->disabled()
                            ->hidden(),
                        Textarea::make('excerpt')
                            ->label('Excerpt For The Post')
                            ->placeholder('Write a brief summary of the post')
                            ->required()
                            ->maxLength(256)
                            ->columnSpanFull(),
                    ])->columns(2),
                Section::make('Post Body')
                    ->description('Write What You are Up to!')
                    ->icon('heroicon-o-pencil')
                    ->schema([
                        RichEditor::make('contents')
                        ->required()
                    ]),
                Section::make('Post Thumbnail')
                    ->description('A Beautiful Thumbnail For The Post!')
                    ->schema([
                        FileUpload::make('thumbnail')
                            ->image()
                            ->required()
                            ->disk('uploads')
                            ->maxSize('1024')
                    ]),
                Section::make('Post Category')
    ->description('Select the category for your post.')
    ->schema([
        Select::make('category_id')
            ->label('Category')
            ->relationship('category', 'name')
            ->required()
            ->preload(),
    ]),

            ])
            ->statePath('data')
            ->model($this->post);
    }


    public function save(): void
{
    // Get form data
    $data = $this->form->getState(); 

    // Make sure the 'id' is part of the form data
    $data['user_id'] = auth()->id();
    $data['published_at'] = Carbon::now(); 

        $this->post->update($data);

        $this->form->model($this->post)->saveRelationships();

    $this->redirect('/');
}

    public function render(): View
    {
        return view('livewire.edit-post');
    }
}
