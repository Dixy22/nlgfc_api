<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NewsletterResource\Pages;
use App\Filament\Resources\NewsletterResource\RelationManagers;
use App\Models\Newsletter;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Illuminate\Support\Facades\Storage;
use Filament\Tables\Actions\Action;


class NewsletterResource extends Resource
{
    protected static ?string $model = Newsletter::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

   public static function form(Form $form): Form
{
    return $form->schema([

        TextInput::make('title')
            ->label('Newsletter or Report Title')
            ->required(),

        FileUpload::make('pdf_path')
            ->label('Upload PDF')
            ->directory('newsletters')
            ->acceptedFileTypes(['application/pdf'])
            ->disk('public')
            ->preserveFilenames()
            ->required()

    ]);
}

   public static function table(Table $table): Table
{
   return $table
    ->columns([
        TextColumn::make('id')->label('ID')->sortable(),

        TextColumn::make('title')->label('Title')->searchable(),

        TextColumn::make('pdf_path')
            ->label('Filename')
            ->formatStateUsing(fn ($state) => basename($state)),

        TextColumn::make('created_at')
            ->label('Date Uploaded')
            ->date('d M Y')
            ->sortable(),
    ])
    ->actions([
        // Send to Subscribers button
        Action::make('send')
            ->label('Send to Subscribers')
            ->action(fn ($record) =>
                app(\App\Services\NewsletterService::class)->send($record)
            )
            ->color('success'),

        // Download PDF button
        Action::make('download')
            ->label('Download PDF')
            ->button() // renders as a row button
            ->url(fn ($record) => asset('storage/' . $record->pdf_path))
            ->openUrlInNewTab()
            ->color('primary')
            ->icon('heroicon-o-arrow-down'),

        // Delete button
        Action::make('delete')
            ->label('Delete')
            ->button()
            ->color('danger')
            ->icon('heroicon-o-trash')
            ->requiresConfirmation()
            ->action(fn ($record) => $record->delete()),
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
            'index' => Pages\ListNewsletters::route('/'),
            'create' => Pages\CreateNewsletter::route('/create'),
            'edit' => Pages\EditNewsletter::route('/{record}/edit'),
        ];
    }
}
