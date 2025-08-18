<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LocalAuthorityResource\Pages;
use App\Filament\Resources\LocalAuthorityResource\RelationManagers;
use App\Models\LocalAuthority;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Forms\Components\Section;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LocalAuthorityResource extends Resource
{
    protected static ?string $model = LocalAuthority::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Section::make('Local Authority Details')->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255)
                        ->minLength(2)
                        ->label('Name')
                        ->placeholder('e.g: Blantyre City Council'),
                    Forms\Components\TextInput::make('slug')
                        ->label('Slug')
                        ->required()
                        ->unique('local_authorities', 'slug')
                        ->helperText('Will be auto-generated from title if left empty.'),
                ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('slug')
                    ->searchable()
                    ->sortable(),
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
            'index' => Pages\ListLocalAuthorities::route('/'),
            'create' => Pages\CreateLocalAuthority::route('/create'),
            'edit' => Pages\EditLocalAuthority::route('/{record}/edit'),
        ];
    }
}
