<?php

namespace App\Filament\Resources;

use App\Enums\GenderEnum;
use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationGroup="Users";
    protected static ?int $navigationSort=1;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';


    // public static function getEloquentQuery(): Builder
    // {
    //     return parent::getEloquentQuery()->with('discResult');
    // }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Forms\Components\FileUpload::make("image")
                //     ->avatar(),

                Forms\Components\TextInput::make("name")
                    ->string()
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make("email")
                    ->string()
                    ->required()
                    ->unique(ignoreRecord: true),

                // Forms\Components\Select::make("gender")
                //     ->options(GenderEnum::class)
                //     ->required()
                //     ->native(false)
                //     ->preload(),

                Forms\Components\TextInput::make("gender")
                    ->string()
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make("country_id")
                    ->relationship('country' , 'name')
                    ->preload()
                    ->required()
                    ->native(false),

                Forms\Components\TextInput::make("access_code")
                    ->string()
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('style')
                    ->label('DISC Style')
                    ->default('No Style Assigned') // Handle null values
                    ->disabled(),
                
                Forms\Components\TextInput::make('category_result')
                    ->label('Result')
                    ->default('No Result Assigned') // Handle null values
                    ->disabled(),
                 

              

                        // Forms\Components\TextInput::make('data.discResult.style')
                        //     ->label('Style')
                        //     ->disabled(),
                        // Forms\Components\TextInput::make('data.discResult.category_result')
                        //     ->label('Category Result')
                        //     ->disabled(),
                        //     Forms\Components\BelongsToSelect::make('email')
                        //     ->relationship('discResult', 'style') // Specify the relationship and target field
                        //     ->label('Style')
                        //     ->required(),
                        
                        
                // Forms\Components\Select::make("languages")
                //     ->relationship("languages" , "name")
                //     ->multiple()
                //     ->nullable()
                //     ->preload()
                //     ->native(),

                // Forms\Components\TextInput::make("data.position")
                //     ->label('Position'),
                // Forms\Components\TextInput::make("data.company")
                //     ->label('Company'),
                // Forms\Components\TextInput::make("data.rate")
                //     ->label('Rate'),

                // Forms\Components\FileUpload::make("data.video")
                //      ->label('Intro Video')
                //     ->acceptedFileTypes(['video/mp4','video/ogg','video/webm']),

            ]);

    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(User::query()->whereNotNull('access_code')->orderByDesc('id'))           
            ->columns([
                Tables\Columns\TextColumn::make('name'),
                Tables\Columns\TextColumn::make('email'),
                Tables\Columns\TextColumn::make('gender'),
                Tables\Columns\TextColumn::make('access_code'),
            ])
            // ->filters([
            //     Tables\Filters\SelectFilter::make("role")
            //         ->relationship("role" , "name")
            //         ->native(false)
            //         ->preload()
            // ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                //Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'view' => Pages\ViewUser::route('/{record}'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
