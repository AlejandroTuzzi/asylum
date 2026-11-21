<?php

namespace App\Filament\Concerns;

/** Página solo para administradores (Filament responde 403 a los demás, también al guardar). */
trait AdminOnlyPage
{
    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }
}
