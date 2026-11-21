<?php

namespace App\Filament\Resources\Users;

use App\Filament\Concerns\AdminOnlyResource;
use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Models\User;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use UnitEnum;

class UserResource extends Resource
{
    use AdminOnlyResource;

    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|UnitEnum|null $navigationGroup = 'Ajustes';

    protected static ?string $navigationLabel = 'Usuarios';

    protected static ?string $modelLabel = 'usuario';

    protected static ?string $pluralModelLabel = 'usuarios';

    protected static ?string $slug = 'usuarios';

    protected static ?int $navigationSort = 9;

    /** Nadie puede quitarse a sí mismo el rol de administrador ni desactivarse (evita quedar sin acceso). */
    protected static function isSelf(?Model $record): bool
    {
        return $record !== null && $record->is(auth()->user());
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(2)->schema([
                TextInput::make('name')->label('Nombre')->required(),
                TextInput::make('email')->label('Email')->email()->required()->unique(ignoreRecord: true),
            ])->columnSpanFull(),
            Radio::make('role')->label('Rol')
                ->options(User::ROLES)
                ->descriptions(User::ROLE_DESCRIPTIONS)
                ->default(User::ROLE_EDITOR)
                ->required()
                ->disabled(fn (?Model $record) => static::isSelf($record))
                ->helperText(fn (?Model $record) => static::isSelf($record) ? 'No podés cambiar tu propio rol.' : null)
                ->columnSpanFull(),
            TextInput::make('password')->label('Contraseña')->password()->revealable()
                ->rule(Password::min(10)->letters()->numbers())
                ->required(fn (string $operation) => $operation === 'create')
                ->dehydrated(fn (?string $state) => filled($state))
                ->dehydrateStateUsing(fn (string $state) => Hash::make($state))
                ->helperText('Mínimo 10 caracteres con letras y números. Al editar, dejalo vacío para no cambiarla.'),
            Toggle::make('is_active')->label('Puede entrar al back office')
                ->default(true)
                ->disabled(fn (?Model $record) => static::isSelf($record))
                ->helperText('Apagalo cuando alguien deja el equipo: conserva lo que cargó, pero ya no puede entrar.')
                ->inline(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')->label('Nombre')->weight('bold')->searchable()
                    ->description(fn (User $record) => $record->is(auth()->user()) ? 'Vos' : null),
                TextColumn::make('email')->label('Email')->searchable(),
                TextColumn::make('role')->label('Rol')->badge()
                    ->formatStateUsing(fn (string $state) => User::ROLES[$state] ?? $state)
                    ->color(fn (string $state) => $state === User::ROLE_ADMIN ? 'primary' : 'gray'),
                IconColumn::make('is_active')->label('Activo')->boolean(),
                TextColumn::make('created_at')->label('Alta')->date('d/m/Y'),
            ])
            ->recordActions([
                EditAction::make()->modalWidth('2xl'),
                DeleteAction::make()->hidden(fn (User $record) => $record->is(auth()->user())),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageUsers::route('/')];
    }
}
