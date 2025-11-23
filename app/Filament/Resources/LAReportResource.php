<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\LAReport;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Section;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\LAReportResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\LAReportResource\RelationManagers;

class LAReportResource extends Resource
{
    protected static ?string $model = LAReport::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';

    public static function form(Form $form): Form
    {
        $user = Auth::user();
        return $form
            ->schema([
                //
                Section::make('LA Report Details')->schema([
                    Forms\Components\TextInput::make('title')
                        ->required()
                        ->maxLength(255)
                        ->minLength(2)
                        ->label('Title')
                        ->placeholder('e.g: Blantyre City Council'),
                    Forms\Components\Select::make('type')
                        ->options([
                            'financial' => 'Financial',
                            'technical' => 'Technical',
                        ])
                        ->required(),
                    Forms\Components\Select::make('period')
                        ->options([
                            'quarterly' => 'Quarterly',
                            'annually' => 'Annually',
                        ])
                        ->required(),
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
                        ->default(fn() => $user->local_authority_id)
                        ->dehydrated()
                        ->hidden(fn() => $user->is_nlgfc),

                    Forms\Components\FileUpload::make('file')
                        ->label('Report File')
                        ->disk('public')
                        ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                        ->maxSize(10240) // 10MB
                        ->directory('la-reports')
                        ->downloadable()
                        ->openable()
                        ->previewable(false)
                        ->visibility('public'),
                    Forms\Components\Hidden::make('user_id')
                        ->default(Auth::id()),
                ])->columns(2),
                Section::make('LA Report Description')->schema([
                    Forms\Components\RichEditor::make('description')
                        ->label('Description')
                        ->placeholder('e.g: Blantyre City Council')
                        ->columnSpan(2),
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(LAReport::byAuthority())
            ->columns([
                //
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('period')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'financial' => 'Financial',
                        'technical' => 'Technical',
                    ]),

                Tables\Filters\SelectFilter::make('period')
                    ->options([
                        'quarterly' => 'Quarterly',
                        'annually' => 'Annually',
                    ]),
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
            'index' => Pages\ListLAReports::route('/'),
            'create' => Pages\CreateLAReport::route('/create'),
            'edit' => Pages\EditLAReport::route('/{record}/edit'),
        ];
    }
}
