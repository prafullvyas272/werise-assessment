<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Enums\RescheduleReason;
use App\Filament\Resources\UserResource;
use App\Http\Controllers\RescheduleOrderController;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\ViewRecord;

class ViewUser extends ViewRecord
{
    protected static string $resource = UserResource::class;


    protected function mutateFormDataBeforeFill(array $data): array
    {      
        $data['style'] = $this->record->discResult->style ?? 'N/A';
        $data['category_result'] = $this->record->discResult->category_result ?? 'N/A';
        // Logic to convert 'M' or 'F' to 'Male' or 'Female'
        if (isset($data['gender'])) {
            $data['gender'] = ($data['gender'] === 'm') ? 'Male' : (($data['gender'] === 'f') ? 'Female' : 'Unknown');
        }
        return $data;
    }
    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Action::make('Assessment')
                ->action(function ($data, $record){

                    redirect()->route('filament.admin.resources.assessments.view', [$this->record->assessments()->first()]);

                }),

        ];
    }
     
}
