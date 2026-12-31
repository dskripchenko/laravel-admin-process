<?php

declare(strict_types=1);

namespace Dskripchenko\LaravelAdminProcess\Status;

use Dskripchenko\LaravelAdmin\Panel\Panels;
use Dskripchenko\LaravelAdmin\Status\StatusIndicator;
use Dskripchenko\LaravelAdminProcess\Permissions;
use Dskripchenko\LaravelAdminProcess\Resources\ProcessIncidentResource;
use Dskripchenko\ProcessEngine\Engine;
use Illuminate\Support\Facades\Auth;

/**
 * The processes that wait for an operator, in the top bar.
 *
 * An open incident is an instance that cannot go on without a person. The panel
 * hides an indicator whose status is `ok`, so this one speaks only when there
 * is something to do, and only to the people who may open the incidents it
 * points to. Everybody else is told `ok` with an empty label, and the engine is
 * not asked for them.
 *
 * The thresholds are those of the incidents health check
 * (`admin-process.health.incidents`), so the top bar and the health page agree.
 */
final class ProcessIncidentsStatusIndicator implements StatusIndicator
{
    public function key(): string
    {
        return 'admin.process';
    }

    /**
     * @return array{status: 'ok'|'warning'|'error'|'unknown', label: string, detail?: string, url?: string}
     */
    public function state(): array
    {
        if (! $this->allowed()) {
            return ['status' => 'ok', 'label' => ''];
        }

        $open = (int) (app(Engine::class)->health()['open_incidents'] ?? 0);

        $warning = max(1, (int) config('admin-process.health.incidents.warning', 1));
        $error = max($warning, (int) config('admin-process.health.incidents.failing', 10));
        $status = match (true) {
            $open >= $error => 'error',
            $open >= $warning => 'warning',
            default => 'ok',
        };

        return [
            'status' => $status,
            // Not a plural form: with a Russian source string trans_choice falls
            // back to English for a Russian panel.
            'label' => $status === 'ok'
                ? __('Инцидентов нет')
                : __('Ждут оператора: :count', ['count' => $open]),
            'detail' => __('Открытые инциденты процессов'),
            'url' => '/r/'.ProcessIncidentResource::slug(),
        ];
    }

    /**
     * The same rule the panel applies to widget permissions: a user model
     * without the access trait is not subject to the role matrix.
     */
    private function allowed(): bool
    {
        $user = Auth::guard(Panels::currentGuard())->user();
        if ($user === null) {
            return false;
        }

        return ! method_exists($user, 'hasAccess') || (bool) $user->hasAccess(Permissions::INCIDENTS_VIEW);
    }
}
