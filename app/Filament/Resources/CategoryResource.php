<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Set;
use App\Models\Category;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Resources\Resource;
use Filament\Resources\Pages\Page;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Actions\DeleteAction;
use Illuminate\Database\Eloquent\Builder;
use Rawilk\FilamentPasswordInput\Password;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use App\Filament\Resources\CategoryResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\CategoryResource\RelationManagers;
use App\Filament\Resources\CategoryResource\Pages\ManageCategories;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Columns\TextColumn;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationIcon = 'heroicon-o-folder';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->required()
                    ->label('Category Name')
                    ->maxLength(255)
                    ->minLength(3)
                    ->autofocus()
                    ->placeholder('Enter Category Name')
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),
                TextInput::make('slug')
                    ->label('Category Slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->disabled()
                    ->dehydrated()
                    ->helperText('Slug Automatically Generated'),
                Select::make('text_color')
                    ->label('Text Color')
                    ->options([
                        'text-red-500' => 'Red',
                        'text-blue-500' => 'Blue',
                        'text-green-500' => 'Green',
                        'text-yellow-500' => 'Yellow',
                        'text-purple-500' => 'Purple',
                        'text-pink-500' => 'Pink',
                        'text-gray-500' => 'Gray',
                        'text-indigo-500' => 'Indigo',
                        'text-teal-500' => 'Teal',
                        'text-orange-500' => 'Orange',
                        'text-white' => 'white'
                    ]),
                Select::make('bg_color')
                    ->label('Background Color')
                    ->options([
                        'text-red-500' => 'Red',
                        'text-blue-500' => 'Blue',
                        'text-green-500' => 'Green',
                        'text-yellow-500' => 'Yellow',
                        'text-purple-500' => 'Purple',
                        'text-pink-500' => 'Pink',
                        'text-gray-500' => 'Gray',
                        'text-indigo-500' => 'Indigo',
                        'text-teal-500' => 'Teal',
                        'text-orange-500' => 'Orange',
                    ]),
                Textarea::make('description')
                    ->label('Category Description')
                    ->columnSpan(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('slug'),
                TextColumn::make('description')
                    ->limit(50)
                    ->tooltip(fn(Category $record) => $record->description)
            ])
            ->filters([
                //
            ])
            ->actions([
                ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageCategories::route('/'),
        ];
    }
}
