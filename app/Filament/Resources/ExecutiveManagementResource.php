<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExecutiveManagementResource\Pages;
use App\Filament\Resources\ExecutiveManagementResource\RelationManagers;
use App\Models\ExecutiveManagement;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Tables\Columns\ImageColumn;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ExecutiveManagementResource extends Resource
{
    protected static ?string $model = ExecutiveManagement::class;

    protected static ?string $navigationGroup = 'Leadership';

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Section::make('Executive Management Details')->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255)
                        ->minLength(2)
                        ->label('Name'),
                    Forms\Components\Select::make('position')
                        ->required()
                        ->options([
                            'Executive Director' => 'Executive Director',
                            'Acting Executive Director' => 'Acting Executive Director',
                            'Director of Planning & Development' => 'Director of Planning & Development',
                            'Acting Director of Planning & Development' => 'Acting Director of Planning & Development',
                            'Director of Social & Economic Development Services' => 'Director of Social & Economic Development Services',
                            'Acting Director of Social & Economic Development Services' => 'Acting Director of Social & Economic Development Services',
                            'Director of Finance & Fiscal Decentralization' => 'Director of Finance & Fiscal Decentralization',
                            'Acting Director of Finance & Fiscal Decentralization' => 'Acting Director of Finance & Fiscal Decentralization',
                            'Director of Administration & Corporate Services' => 'Director of Administration & Corporate Services',
                            'Acting Director of Administration & Corporate Services' => 'Acting Director of Administration & Corporate Services',
                        ]),
                    // Forms\Components\FileUpload::make('image')
                    //     ->disk('public')
                    //     ->directory('executive-management')
                    //     ->image()
                    //     ->required()
                    //     ->visibility('public'),
                    Forms\Components\FileUpload::make('image')
                        ->disk('public')
                        ->directory('executive-management')
                        ->image()
                        ->required()
                        ->visibility('public'),
                    // Remove this line: ->storeFileNamesIn('image')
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
                        ->searchable(),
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
                ImageColumn::make('image')
                    ->circular()
                    ->height(80)
                    ->width(80)
                    ->getStateUsing(function ($record) {
                        return $record->image ? asset('storage/' . $record->image) : null;
                    }),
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
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListExecutiveManagement::route('/'),
            'create' => Pages\CreateExecutiveManagement::route('/create'),
            'edit' => Pages\EditExecutiveManagement::route('/{record}/edit'),
        ];
    }
}
