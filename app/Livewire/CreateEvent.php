<?php

namespace App\Livewire;

use Livewire\Component;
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
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Carbon\Carbon;

class CreateEvent extends Component implements HasForms
{
    use InteractsWithForms;

    public ?array $data = [];
    
    public function mount(): void
    {
        $this->form->fill();
    }
    
    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\Section::make('Event Information')  // Title for the section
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
                        ->disk('uploads')
                        ->directory('events')
                        ->nullable(),

                    Forms\Components\DatePicker::make('deleted_at')
                        ->label('Deleted At')
                        ->hidden(),
                ])
        ])
        ->statePath('data')
        ->model(Event::class);
}

    
    public function create(): void
    {
        $data = $this->form->getState(); // Get form data

        $data['user_id'] = auth()->id();

        $event = Event::create($data); // Save post

        // Save the relationships from the form to the post after it is created.
        $this->form->model($event)->saveRelationships();

        $this->redirect('/');
    }
    
    public function render()
    {
        return view('livewire.create-event');
    }
}
