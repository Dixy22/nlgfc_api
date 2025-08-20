<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BoardOfDirectorResource\Pages;
use App\Filament\Resources\BoardOfDirectorResource\RelationManagers;
use App\Models\BoardOfDirector;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BoardOfDirectorResource extends Resource
{
    protected static ?string $model = BoardOfDirector::class;

    protected static ?string $navigationGroup = 'Leadership';

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Section::make('Board Of Director Details')->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255)
                        ->minLength(2)
                        ->label('Name'),
                    Forms\Components\Select::make('position')
                        ->required()
                        ->options([
                            'Chairman' => 'Chairman',
                            'Member' => 'Member',
                        ]),
                ])->columns(2),
                Section::make('Other Details')->schema([
                    Forms\Components\FileUpload::make('image')
                        ->disk('public')
                        ->directory('board-of-directors')
                        ->image()
                        ->required(),
                    Forms\Components\Select::make('sort_order')
                        ->label('Position')
                        ->options(function () {
                            $maxOrder = static::getModel()::max('sort_order') ?? 0;
                            return collect(range(1, $maxOrder + 5))
                                ->mapWithKeys(fn($i) => [$i => "Position {$i}"])
                                ->toArray();
                        })
                        ->default(function () {
                            return (static::getModel()::max('sort_order') ?? 0) + 1;
                        })
                        ->searchable()
                ])->columns(2),
                Section::make('Biography')->schema([
                    Forms\Components\RichEditor::make('bio')
                        ->columnSpanFull()
                        ->required()
                ])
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
                Tables\Columns\TextColumn::make('position')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\ImageColumn::make('image'),
                Tables\Columns\ToggleColumn::make('status')
                    ->label('Active')
                    ->onColor('success')
                    ->offColor('danger')
                    ->onIcon('heroicon-o-check'),

            ])
            ->filters([
                //
            ])
            ->actions([
                //
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListBoardOfDirectors::route('/'),
            'create' => Pages\CreateBoardOfDirector::route('/create'),
            'edit' => Pages\EditBoardOfDirector::route('/{record}/edit'),
        ];
    }
}
