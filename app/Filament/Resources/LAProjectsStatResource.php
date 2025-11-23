<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\LAProjectsStat;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Section;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\LAProjectsStatResource\Pages;
use App\Filament\Resources\LAProjectsStatResource\RelationManagers;

class LAProjectsStatResource extends Resource
{
    protected static ?string $model = LAProjectsStat::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationGroup = 'Projects';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        $user = Auth::user();
        return $form
            ->schema([
                //
                Section::make('Project Statistics')->schema([
                    Forms\Components\Select::make('project_id')
                        ->relationship('project', 'name') // Adjust 'name' to your project title field
                        ->required()
                        ->searchable()
                        ->preload()
                        ->columnSpan(1),

                    // Only show authority selector to NLGFC users
                    Forms\Components\Select::make('local_authority_id')
                        ->relationship('localAuthority', 'name')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->default($user->local_authority_id)
                        ->disabled(fn() => (bool) $user->local_authority_id)
                        ->hidden(fn() => !$user->is_nlgfc)
                        ->columnSpan(1),

                    // Hidden field for DIO users to automatically set their local_authority_id
                    Forms\Components\Hidden::make('local_authority_id')
                        ->default($user->local_authority_id)
                        ->hidden(fn() => $user->is_nlgfc),

                    Forms\Components\TextInput::make('total_projects')
                        ->required()
                        ->numeric()
                        ->minValue(0)
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('no_of_beneficiaries')
                        ->numeric()
                        ->minValue(0)
                        ->nullable()
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('total_funds_disbursed')
                        ->required()
                        ->numeric()
                        ->minValue(0)
                        ->step(0.01)
                        ->prefix('K')
                        ->columnSpan(2),
                    Forms\Components\Hidden::make('user_id')
                        ->default(Auth::id()),
                ])
                    ->columns(2),


            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(LAProjectsStat::byAuthority())
            ->columns([
                //
                Tables\Columns\TextColumn::make('project.name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('localAuthority.name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_projects')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('no_of_beneficiaries')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_funds_disbursed')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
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
            'index' => Pages\ListLAProjectsStats::route('/'),
            'create' => Pages\CreateLAProjectsStat::route('/create'),
            'edit' => Pages\EditLAProjectsStat::route('/{record}/edit'),
        ];
    }
}
