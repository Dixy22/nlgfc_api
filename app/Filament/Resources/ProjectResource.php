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
use App\Models\ProjectStatus;
use App\Models\FundingType;
use App\Filament\Resources\ProjectResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;
    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationGroup = 'Projects';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Project Details')->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255)
                        ->minLength(2)
                        ->label('Project Name')
                        ->placeholder('e.g: GESD Project')
                        ->reactive()
                        ->afterStateUpdated(fn($state, callable $set) => $set('slug', Str::slug($state))),

                    Forms\Components\TextInput::make('slug')
                        ->label('URL Slug')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->helperText('Auto-generated from name, but can be customized'),

                    Forms\Components\Select::make('project_status_id')
                        ->label('Project Status')
                        ->options(ProjectStatus::all()->pluck('name', 'id'))
                        ->required()
                        ->searchable()
                        ->preload(),

                    Forms\Components\Select::make('funding_type_id')
                        ->label('Funding Type')
                        ->options(FundingType::all()->pluck('name', 'id'))
                        ->required()
                        ->searchable()
                        ->preload(),

                    Forms\Components\TextInput::make('website')
                        ->label('Project Website')
                        ->url()
                        ->placeholder('https://www.example.com'),

                    Forms\Components\Select::make('page_id')
                        ->label('Related Page')
                        ->relationship('page', 'title')
                        ->searchable()
                        ->preload()
                        ->nullable(),
                ])->columns(2),

                Section::make('Media')->schema([
                    Forms\Components\FileUpload::make('logo')
                        ->disk('public')
                        ->directory('projects/logo')
                        ->label('Project Logo')
                        ->image()
                        ->helperText('Recommended size: 300x300px')
                        ->maxSize(1024),

                    Forms\Components\FileUpload::make('bg_image')
                        ->disk('public')
                        ->directory('projects/background')
                        ->label('Background Image')
                        ->image()
                        ->helperText('Recommended size: 1200x600px')
                        ->maxSize(2048),
                ])->columns(2),

                Section::make('Project Description')->schema([
                    Forms\Components\RichEditor::make('description')
                        ->required()
                        ->columnSpanFull()
                        ->toolbarButtons([
                            'bold',
                            'italic',
                            'link',
                            'bulletList',
                            'orderedList'
                        ]),
                ]),

                Section::make('Project Components')->schema([
                    Forms\Components\Repeater::make('components')
                        ->schema([
                            Forms\Components\TextInput::make('title')
                                ->required()
                                ->placeholder('Component Title'),
                            Forms\Components\RichEditor::make('description')
                                ->required()
                                ->placeholder('Component Description'),
                        ])
                        ->defaultItems(1)
                        ->columnSpanFull()
                        ->collapsible()
                        ->itemLabel(fn(array $state): ?string => $state['title'] ?? null),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->label('Logo')
                    ->size(40),

                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('status.name')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Current' => 'success',
                        'Upcoming' => 'warning',
                        'Past' => 'gray',
                        default => 'gray',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('fundingType.name')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Government Funded' => 'primary',
                        'Donor Funded' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->relationship('status', 'name')
                    ->label('Project Status'),

                Tables\Filters\SelectFilter::make('fundingType')
                    ->relationship('fundingType', 'name')
                    ->label('Funding Type'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            // You can add relation managers for project stats, etc.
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
