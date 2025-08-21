<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Resources\Resource;
use App\Models\ProcurementNotice;
use Filament\Forms\Components\Section;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\ProcurementNoticeResource\Pages;
use App\Filament\Resources\ProcurementNoticeResource\RelationManagers;

class ProcurementNoticeResource extends Resource
{
    protected static ?string $model = ProcurementNotice::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Section::make('Procurement Notice Details')->schema([
                    Forms\Components\TextInput::make('title')
                        ->required()
                        ->maxLength(255)
                        ->minLength(2)
                        ->label('Title')
                        ->reactive()
                        ->afterStateUpdated(fn($state, callable $set) => $set('slug', Str::slug($state))),
                    Forms\Components\TextInput::make('slug')
                        ->label('Slug')
                        ->required()
                        ->unique('procurement_notices', 'slug')
                        ->maxLength(255),
                    Forms\Components\Hidden::make('user_id')
                        ->default(fn() => Auth::user()->id),
                    Forms\Components\Select::make('type')
                        ->options([
                            'Tender' => 'Tender',
                            'Bid' => 'Bid',
                        ])
                        ->required()
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            // Regenerate reference when type changes
                            $prefix = strtoupper(substr($state, 0, 1));
                            $timestamp = now()->format('YmdHis');
                            $random = Str::random(4);
                            $set('reference', "{$prefix}-{$timestamp}-{$random}");
                        }),
                    Forms\Components\TextInput::make('reference')
                        ->required()
                        ->disabled()
                        ->dehydrated()
                        ->label('Reference Number')
                        ->default(function (callable $get) {
                            $type = $get('type') ?? 'Tender';
                            $prefix = strtoupper(substr($type, 0, 1));
                            $timestamp = now()->format('YmdHis');
                            $random = Str::random(4);
                            return "{$prefix}-{$timestamp}-{$random}";
                        })
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set, callable $get) {
                            if (empty($state) || $state === 'Will be generated automatically') {
                                $type = $get('type') ?? 'Tender';
                                $prefix = strtoupper(substr($type, 0, 1));
                                $timestamp = now()->format('YmdHis');
                                $random = Str::random(4);
                                $set('reference', "{$prefix}-{$timestamp}-{$random}");
                            }
                        }),
                    Forms\Components\DatePicker::make('closing_date')
                        ->minDate(now())
                        ->reactive()
                        ->afterStateUpdated(fn($state, callable $set) => $set('closing_date', $state))
                        ->label('Closing Date'),
                ])->columns(2),
                Section::make('Decription')->schema([
                    Forms\Components\MarkdownEditor::make('description')
                        ->required(),
                ])

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //

                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('reference')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('closing_date')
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
            'index' => Pages\ListProcurementNotices::route('/'),
            'create' => Pages\CreateProcurementNotice::route('/create'),
            'edit' => Pages\EditProcurementNotice::route('/{record}/edit'),
        ];
    }
}
