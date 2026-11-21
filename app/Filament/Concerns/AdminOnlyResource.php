<?php

namespace App\Filament\Concerns;

use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

/**
 * Recurso solo para administradores: los editores no lo ven en el menú,
 * ni en la búsqueda, ni pueden abrir sus URLs (listar, crear, editar, borrar).
 */
trait AdminOnlyResource
{
    public static function getAuthorizationResponse(string|UnitEnum $action, ?Model $record = null): Response
    {
        if (! auth()->user()?->isAdmin()) {
            return Response::deny('Esta sección es solo para administradores.');
        }

        return parent::getAuthorizationResponse($action, $record);
    }
}
