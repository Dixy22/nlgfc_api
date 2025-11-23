<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\LANews;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Section;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\LANewsResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\LANewsResource\RelationManagers;

class LANewsResource extends Resource
{
    protected static ?string $model = LANews::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    public static function form(Form $form): Form
    {
        $user = Auth::user();
        return $form
            ->schema([
                //
                Section::make('Content')->schema([
                    Forms\Components\TextInput::make('title')
                        ->required()
                        ->maxLength(255)
                        ->minLength(2)
                        ->required()
                        ->reactive()
                        ->afterStateUpdated(fn($state, callable $set) => $set('slug', Str::slug($state))),
                    Forms\Components\TextInput::make('slug')
                        ->label('Slug')
                        ->required()
                        ->unique('l_a_news', 'slug')
                        ->helperText('Will be auto-generated from title if left empty.'),
                    Forms\Components\FileUpload::make('image')
                        ->disk('public')
                        ->directory('lanews')
                        ->required()
                        ->image(),
                    Forms\Components\RichEditor::make('content')
                        ->required()
                        ->columnSpanFull(),
                    Forms\Components\Select::make('local_authority_id')
                        ->relationship('local_authority', 'name')
                        ->label('Local Authority')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->default($user->local_authority_id)
                        ->disabled(fn() => (bool) $user->local_authority_id)
                        ->hidden(fn() => !$user->is_nlgfc),

                    // Hidden field for DIO users to automatically set their local_authority_id
                    Forms\Components\Hidden::make('local_authority_id')
                        ->default(fn() => $user->local_authority_id)
                        ->dehydrated()
                        ->hidden(fn() => $user->is_nlgfc),

                    Forms\Components\Hidden::make('user_id')
                        ->default(Auth::id()),
                ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(LANews::byAuthority())
            ->columns([
                //
                Tables\Columns\TextColumn::make('title'),
                Tables\Columns\ImageColumn::make('image')
                    ->circular()
                    ->height(80)
                    ->width(80)
                    ->getStateUsing(function ($record) {
                        return $record->image ? asset('storage/' . $record->image) : null;
                    }),
                Tables\Columns\TextColumn::make('user.name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('local_authority.name')
                    ->label('Local Authority')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\SelectColumn::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'review' => 'In Review',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ])
                    ->rules(['required'])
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
            'index' => Pages\ListLANews::route('/'),
            'create' => Pages\CreateLANews::route('/create'),
            'edit' => Pages\EditLANews::route('/{record}/edit'),
        ];
    }
}
