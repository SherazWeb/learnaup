<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\Quiz;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Columns\{TextColumn, BadgeColumn};
use App\Filament\Resources\QuizResource\Pages\EditQuiz;
use App\Filament\Resources\QuizResource\Pages\CreateQuiz;
use App\Filament\Resources\QuizResource\Pages\ListQuizzes;
use Filament\Forms\Components\{TextInput, Textarea, Select, DateTimePicker, Repeater, Grid, Toggle};

class QuizResource extends Resource
{
    protected static ?string $model = Quiz::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Quizzes Management';
    protected static ?string $pluralLabel = 'Quizzes';
    protected static ?string $label = 'Quiz';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(2)->schema([
                    TextInput::make('title')
                        ->label('Quiz Title')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('category')
                        ->label('Category')
                        ->placeholder('e.g. Programming, English, etc.')
                        ->maxLength(100),

                    TextInput::make('duration_minutes')
                        ->numeric()
                        ->default(10)
                        ->label('Duration (minutes)'),

                    DateTimePicker::make('start_time')
                        ->label('Start Time')
                        ->seconds(false),

                    Textarea::make('description')
                        ->columnSpanFull()
                        ->label('Description')
                        ->rows(2),
                ]),

                // 🧠 Add Questions
                Repeater::make('questions')
                    ->relationship('questions')
                    ->label('Quiz Questions')
                    ->schema([
                        Textarea::make('question_text')
                            ->label('Question Text')
                            ->required()
                            ->rows(2),

                        TextInput::make('marks')
                            ->numeric()
                            ->default(1)
                            ->label('Marks'),

                        // 🧩 Add Options for this question
                        Repeater::make('options')
                            ->relationship('options')
                            ->label('Options')
                            ->schema([
                                TextInput::make('option_key')
                                    ->label('Key')
                                    ->disabled()
                                    ->dehydrated(true),

                                TextInput::make('option_text')
                                    ->label('Option Text')
                                    ->required(),

                                Toggle::make('is_correct')
                                    ->label('Correct Answer'),
                            ])
                            ->minItems(4)
                            ->maxItems(4)
                            ->defaultItems(4)
                            ->default([
                                ['option_key' => 'a', 'option_text' => '', 'is_correct' => false],
                                ['option_key' => 'b', 'option_text' => '', 'is_correct' => false],
                                ['option_key' => 'c', 'option_text' => '', 'is_correct' => false],
                                ['option_key' => 'd', 'option_text' => '', 'is_correct' => false],
                            ])
                            ->columns(3)

                    ])
                    ->minItems(1)
                    ->addActionLabel('Add Question')
                    ->columns(1)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('category')->sortable(),
                TextColumn::make('duration_minutes')->label('Duration (min)'),
                BadgeColumn::make('questions_count')
                    ->counts('questions')
                    ->label('Questions'),
                TextColumn::make('start_time')->dateTime('d M Y, h:i A')->sortable(),
                TextColumn::make('created_at')->dateTime('d M Y')->label('Created'),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListQuizzes::route('/'),
            'create' => CreateQuiz::route('/create'),
            'edit' => EditQuiz::route('/{record}/edit'),
        ];
    }
}
