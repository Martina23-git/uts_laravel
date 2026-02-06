<?php

namespace App\Filament\Resources\Users;

use Filament\Resources\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Spatie\Permission\Models\Role;

use Filament\Resources\Tables;
use Filament\Tables\Columns\TextColumn;

use Filament\Tables\Filters\SelectFilter;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\Schemas\UserForm;
use App\Filament\Resources\Users\Tables\UsersTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'User';

    public static function form(Schema $schema): Schema
{
    return $form->schema([
        TextInput::make('name')
            ->required()
            ->maxLength(255),

        TextInput::make('email')
            ->email()
            ->required()
            ->unique(ignoreRecord: true),

        TextInput::make('password')
            ->password()
            ->dehydrateStateUsing(fn ($state) => !empty($state) ? bcrypt($state) : null)
            ->required(fn (string $context): bool => $context === 'create')
            ->label('Password'),

        Select::make('roles')
            ->multiple()
            ->relationship('roles', 'name') // relasi Spatie
            ->preload()
            ->label('Assign Roles'),
    ]);
}

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            TextColumn::make('name')
                ->sortable()
                ->searchable()
                ->label('Nama'),

            TextColumn::make('email')
                ->sortable()
                ->searchable()
                ->label('Email'),

            TextColumn::make('roles.name')
                ->label('Roles')
                ->badge()
                ->sortable(),

            TextColumn::make('created_at')
                ->dateTime('d M Y H:i')
                ->label('Dibuat'),
        ])
        ->filters([
            SelectFilter::make('roles')
                ->relationship('roles', 'name')
                ->label('Filter by Role'),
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
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }

}