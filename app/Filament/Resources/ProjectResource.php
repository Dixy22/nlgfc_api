<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Project;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Resources\Resource;
use Filament\Forms\Components\Section;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\ProjectResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\ProjectResource\RelationManagers;
use Filament\Forms\Components\Tabs\Tab;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Section::make('Project Details')->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255)
                        ->minLength(2)
                        ->label('Name')
                        ->placeholder('e.g: GESD')
                        ->reactive()
                        ->afterStateUpdated(fn($state, callable $set) => $set('slug', Str::slug($state))),
                    Forms\Components\TextInput::make('slug')
                        ->label('Slug')
                        ->required()
                        ->unique('projects', 'slug')
                        ->helperText('Will be auto-generated from title if left empty.'),
                    Forms\Components\Select::make('category')
                        ->label('Category')
                        ->options([
                            'Current' => 'Current',
                            'Upcoming' => 'Upcoming',
                            'Past' => 'Past',
                        ])
                        ->required(),
                    Forms\Components\Select::make('subcategory')
                        ->label('Subcategory')
                        ->options([
                            'Goverment Funded' => 'Goverment Funded',
                            'Donor Funded' => 'Donor Funded',
                        ]),
                    Forms\Components\TextInput::make('website')
                        ->label('Website')
                        ->url()
                        ->placeholder('https://www.example.com'),
                    Forms\Components\Select::make('page_id')
                        ->label('Page')
                        ->relationship('page', 'title')
                        ->searchable()
                        ->preload(),
                    Forms\Components\FileUpload::make('logo')
                        ->disk('public')
                        ->directory('project-images')
                        ->label('logo')
                        ->required()
                        ->image(),
                    Forms\Components\FileUpload::make('bg_image')
                        ->disk('public')
                        ->directory('project-images')
                        ->label('Background Image')
                        ->required()
                        ->image(),
                ])->columns(2),
                Section::make('Description')->schema([
                    Forms\Components\RichEditor::make('description')
                        ->required()
                        ->columnSpanFull(),
                ]),
                Section::make('Project Components')->schema([
                    Forms\Components\RichEditor::make('components')
                        ->required()
                        ->columnSpanFull(),
                ]),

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
                Tables\Columns\TextColumn::make('category')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('subcategory')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\ImageColumn::make('logo'),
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
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
