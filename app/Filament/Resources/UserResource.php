<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use Filament\Forms\Get;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Enums\AccountStatusEnum;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Hash;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;
use App\Filament\Resources\UserResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\UserResource\RelationManagers;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'User Roles';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Section::make('User Details')->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255)
                        ->minLength(2)
                        ->label('Full Name')
                        ->placeholder('e.g: John Doe'),
                    Forms\Components\TextInput::make('email')
                        ->required()
                        ->email()
                        ->unique(ignoreRecord: true)
                        ->placeholder('e.g: 0S2k6@example.com')
                        ->label('Email Address'),
                    Forms\Components\Select::make('roles')
                        ->relationship('roles', 'name')
                        ->required()
                        ->placeholder('Select Role...')
                        ->preload()
                        ->searchable()
                        ->dehydrated(false), // This prevents trying to save to a column
                    Forms\Components\Toggle::make('is_nlgfc')
                        ->label('NLGFC Staff Member?')
                        ->live()
                        ->required(),
                    Forms\Components\Select::make('local_authority_id')
                        ->relationship('localAuthority', 'name')
                        ->label('Local Authority')
                        ->placeholder('Select Local Authority...')
                        ->preload()
                        ->searchable()
                        ->hidden(fn(Get $get): bool => $get('is_nlgfc'))
                        ->required(fn(Get $get): bool => !$get('is_nlgfc'))
                ])->columns(2),
                Section::make('Security Details')
                    ->schema([
                        Forms\Components\TextInput::make('password')
                            ->password()
                            ->required(fn($operation) => $operation === 'create') // Only required on create
                            ->rule(Password::default())
                            ->minLength(8)
                            ->maxLength(32)
                            ->autocomplete('new-password')
                            ->dehydrated(fn($state): bool => filled($state))
                            ->dehydrateStateUsing(fn($state): string => Hash::make($state))
                            ->live(debounce: 500)
                            ->confirmed()
                            ->label('Password'),

                        Forms\Components\TextInput::make('password_confirmation')
                            ->password()
                            ->required(fn($operation) => $operation === 'create') // Only required on create
                            ->minLength(8)
                            ->maxLength(32)
                            ->autocomplete('new-password')
                            ->label('Confirm Password')
                            ->dehydrated(false),
                    ])->columns(2)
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
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('roles.name')
                    ->label('Role')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_nlgfc')
                    ->label('NLGFC')
                    ->boolean(),
                Tables\Columns\TextColumn::make('localAuthority.name')
                    ->label('Institution')
                    ->placeholder('NLGFC')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Status')
                    ->onColor('success') // Green when "on"
                    ->offColor('danger') // Red when "off"
                    ->onIcon('heroicon-o-check'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
