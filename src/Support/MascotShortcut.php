<?php

declare(strict_types=1);

namespace Dskripchenko\LaravelAdminProcess\Support;

use Dskripchenko\LaravelAdminMascot\Facades\Mascot;
use Dskripchenko\LaravelAdminMascot\Menu\MascotItem;
use Dskripchenko\LaravelAdminProcess\Permissions;
use Dskripchenko\LaravelAdminProcess\Resources\ProcessIncidentResource;

/**
 * A shortcut to the incidents that wait for an operator in the menu of the
 * mascot, when the mascot is installed (dskripchenko/laravel-admin-mascot, a
 * suggestion, never a requirement). Without it nothing happens.
 */
final class MascotShortcut
{
    public const ID = 'process.incidents';

    public static function register(): void
    {
        if (! (bool) config('admin-process.mascot_menu', true) || ! class_exists(Mascot::class)) {
            return;
        }

        $path = trim((string) config('admin.path', 'admin'), '/');
        $prefix = $path === '' ? '' : '/'.$path;

        Mascot::menu()->add(
            MascotItem::make(self::ID, [
                'en' => 'Waiting for an operator',
                'ru' => 'Ждут оператора',
                'de' => 'Warten auf einen Bediener',
                'zh' => '等待操作员',
            ])
                // The mascot links to a plain address, not to a route of the
                // panel, so the panel's own prefix goes in. A panel mounted at
                // the root has an empty one, and "//r/..." would be refused as
                // a protocol-relative address.
                ->url($prefix.'/r/'.ProcessIncidentResource::slug())
                ->permission(Permissions::INCIDENTS_VIEW)
                ->order(50),
        );
    }
}
