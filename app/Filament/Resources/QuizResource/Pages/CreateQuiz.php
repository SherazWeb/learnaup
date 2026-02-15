<?php

namespace App\Filament\Resources\QuizResource\Pages;

use App\Filament\Resources\QuizResource;
use Filament\Resources\Pages\CreateRecord;
use Carbon\Carbon;

class CreateQuiz extends CreateRecord
{
    protected static string $resource = QuizResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (!empty($data['start_time'])) {
            $data['start_at'] = Carbon::parse($data['start_time'])->addMinute();
        }

        return $data;
    }
}
