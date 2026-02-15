<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EventResource\Pages;
use App\Filament\Resources\EventResource\RelationManagers;
use App\Models\Event;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->label('Event Name'),

                Forms\Components\Textarea::make('description')
                    ->required()
                    ->label('Description'),

                Forms\Components\DatePicker::make('date')
                    ->required()
                    ->label('Date'),

                Forms\Components\TimePicker::make('time')
                    ->required()
                    ->label('Time'),

                Forms\Components\TextInput::make('location')
                    ->required()
                    ->label('Location'),

                Forms\Components\TextInput::make('link')
                    ->url()
                    ->label('Event Link')
                    ->nullable(),

                Forms\Components\Select::make('status')
                    ->options([
                        'scheduled' => 'Scheduled',
                        'cancelled' => 'Cancelled',
                        'completed' => 'Completed',
                    ])
                    ->default('scheduled')
                    ->label('Status')
                    ->required(),

                Forms\Components\TextInput::make('department')
                    ->label('Department')
                    ->nullable(),

                Forms\Components\TextInput::make('semester')
                    ->numeric()
                    ->label('Semester')
                    ->nullable(),

                Forms\Components\FileUpload::make('image')
                    ->image()
                    ->label('Event Image')
                    ->nullable(),

                Forms\Components\DatePicker::make('deleted_at')
                    ->label('Deleted At')
                    ->hidden(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Title')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('date')->label('Date')->sortable(),
                Tables\Columns\TextColumn::make('location')->label('Location')->sortable(),
                Tables\Columns\TextColumn::make('status')->label('Status')->sortable(),
            ])
            ->filters([
                // Add custom filters if needed
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageEvents::route('/'),
        ];
    }
}
