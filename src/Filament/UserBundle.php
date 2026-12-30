<?php

namespace Wsmallnews\User\Filament;

use Wsmallnews\Support\Filament\Resources\ResourceBundle;
use Wsmallnews\User\Filament\Resources\Users\UserResource;

/**
 * Panel components of the user package, registered as one unit by a site-owning plugin.
 */
final class UserBundle extends ResourceBundle
{
    public static function make(): static
    {
        return parent::make()
            ->resources([
                UserResource::class,
            ]);
    }
}
