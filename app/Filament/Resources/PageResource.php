<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\Page;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Filament\Resources\PageResource\Pages;
use Redberry\PageBuilderPlugin\Components\Forms\PageBuilder;


class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('slug')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),

            PageBuilder::make('website_content')
                ->blocks([
                    // Register your blocks here after running artisan make-block

                    \App\Filament\Blocks\BadgeRowBlock::class,
                    \App\Filament\Blocks\BulletListBlock::class,
                    \App\Filament\Blocks\CardGridBlock::class,
                    \App\Filament\Blocks\ValuesGridBlock::class,
                    \App\Filament\Blocks\RichTextBlock::class,
                    \App\Filament\Blocks\FunctionGroupBlock::class,
                    \App\Filament\Blocks\IconHeadingBlock::class,
                    \App\Filament\Blocks\ImageZoomableBlock::class,
                    \App\Filament\Blocks\ProjectContentBlock::class,
                    \App\Filament\Blocks\FeaturesGridBlock::class,

                    // Add more blocks as needed

                ])
                ->reorderable()
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('slug')->searchable(),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([])
            ->actions([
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'view'   => Pages\ViewPage::route('/{record}'),
            'edit'   => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
