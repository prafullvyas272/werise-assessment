<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AccessCodeResource\Pages;
use App\Filament\Resources\AccessCodeResource\RelationManagers;
use App\Models\AccessCode;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;

class AccessCodeResource extends Resource
{
    protected static ?string $model = AccessCode::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
         return $form
            ->schema([
                Forms\Components\TextInput::make('code')
                    ->label('Code')
                    ->required()
                    ->maxLength(244),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('max_use')
                    ->label('Max Use')
                    ->numeric()
                    ->required(),
                /*Forms\Components\TextInput::make('already_used')
                    ->label('Already Used')
                    ->numeric()
                    ->required(),
                Forms\Components\TextInput::make('pending_use')
                    ->label('Pending Use')
                    ->numeric()
                    ->required(),*/
                Forms\Components\DatePicker::make('expire_date')
                    ->label('Expire Date')
                    ->required(),
            ]);
    }

  /*  public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }*/

        public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('code')->label('Code')->searchable(),
                TextColumn::make('status')->label('Status'),
                TextColumn::make('max_use')->label('Max Use'),
                TextColumn::make('already_used')->label('Already Used'),
                //TextColumn::make('pending_use')->label('Pending Use'),
                TextColumn::make('expire_date')->label('Expire Date')->date(),
                //TextColumn::make('created_at')->label('Created At')->dateTime(),
                //TextColumn::make('updated_at')->label('Updated At')->dateTime(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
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
            'index' => Pages\ListAccessCodes::route('/'),
            'create' => Pages\CreateAccessCode::route('/create'),
            'edit' => Pages\EditAccessCode::route('/{record}/edit'),
        ];
    }
}
