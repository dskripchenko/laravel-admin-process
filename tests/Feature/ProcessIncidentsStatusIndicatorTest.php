<?php

declare(strict_types=1);

namespace Dskripchenko\LaravelAdminProcess\Tests\Feature;

use Dskripchenko\LaravelAdmin\Admin;
use Dskripchenko\LaravelAdminProcess\Permissions;
use Dskripchenko\LaravelAdminProcess\Status\ProcessIncidentsStatusIndicator;
use Dskripchenko\LaravelAdminProcess\Tests\Fixtures\Charge;
use Dskripchenko\LaravelAdminProcess\Tests\TestCase;

final class ProcessIncidentsStatusIndicatorTest extends TestCase
{
    /** One open incident for each call: the charge times out and the instance waits for a person. */
    private function incidents(int $count): void
    {
        Charge::$timeout = true;
        for ($i = 0; $i < $count; $i++) {
            $this->order('I-'.uniqid(), pay: true);
        }
    }

    /** @return array{status: string, label: string, detail?: string, url?: string} */
    private function state(): array
    {
        return app(ProcessIncidentsStatusIndicator::class)->state();
    }

    public function test_it_has_the_key_the_mascot_and_the_panel_know_it_by(): void
    {
        $this->assertSame('admin.process', (new ProcessIncidentsStatusIndicator)->key());
    }

    public function test_it_is_registered_with_the_panel(): void
    {
        $this->assertContains(ProcessIncidentsStatusIndicator::class, app(Admin::class)->getStatusIndicators());
    }

    public function test_it_is_ok_while_nothing_waits_for_an_operator(): void
    {
        $this->actingAsAdmin(permissions: [Permissions::INCIDENTS_VIEW]);
        $this->order('A-1');

        $this->assertSame('ok', $this->state()['status']);
    }

    public function test_an_open_incident_is_a_warning_that_points_at_the_incidents(): void
    {
        $this->actingAsAdmin(permissions: [Permissions::INCIDENTS_VIEW]);
        $this->incidents(1);

        $state = $this->state();

        $this->assertSame('warning', $state['status']);
        $this->assertSame('Waiting for an operator: 1', $state['label']);
        $this->assertSame('Open process incidents', $state['detail']);
        $this->assertSame('/r/process-incidents', $state['url']);
    }

    public function test_the_thresholds_are_those_of_the_incidents_health_check(): void
    {
        $this->actingAsAdmin(permissions: [Permissions::INCIDENTS_VIEW]);
        config(['admin-process.health.incidents' => ['warning' => 2, 'failing' => 3]]);

        $this->incidents(1);
        $this->assertSame('ok', $this->state()['status']);

        $this->incidents(1);
        $this->assertSame('warning', $this->state()['status']);

        $this->incidents(1);
        $state = $this->state();
        $this->assertSame('error', $state['status']);
        $this->assertSame('Waiting for an operator: 3', $state['label']);
    }

    public function test_a_failing_threshold_below_the_warning_one_never_beats_it(): void
    {
        $this->actingAsAdmin(permissions: [Permissions::INCIDENTS_VIEW]);
        config(['admin-process.health.incidents' => ['warning' => 3, 'failing' => 1]]);
        $this->incidents(2);

        $this->assertSame('ok', $this->state()['status']);

        $this->incidents(1);
        $this->assertSame('error', $this->state()['status']);
    }

    public function test_a_person_without_the_permission_is_told_ok_and_nothing_else(): void
    {
        $this->actingAsAdmin(permissions: [Permissions::VIEW]);
        $this->incidents(2);

        $this->assertSame(['status' => 'ok', 'label' => ''], $this->state());
    }

    public function test_a_guest_is_told_ok_and_nothing_else(): void
    {
        $this->incidents(2);

        $this->assertSame(['status' => 'ok', 'label' => ''], $this->state());
    }

    public function test_the_status_endpoint_carries_it_for_the_people_who_may_see_it(): void
    {
        $this->actingAsAdmin(permissions: [Permissions::INCIDENTS_VIEW]);
        $this->incidents(2);

        $indicator = $this->indicatorFromTheEndpoint();

        $this->assertSame('warning', $indicator['status']);
        $this->assertSame('Waiting for an operator: 2', $indicator['label']);
        $this->assertSame('/r/process-incidents', $indicator['url']);
    }

    public function test_the_status_endpoint_tells_the_others_ok(): void
    {
        $this->actingAsAdmin(permissions: [Permissions::VIEW]);
        $this->incidents(2);

        $indicator = $this->indicatorFromTheEndpoint();

        $this->assertSame('ok', $indicator['status']);
        $this->assertSame('', $indicator['label']);
    }

    /** @return array<string, mixed> */
    private function indicatorFromTheEndpoint(): array
    {
        $payload = $this->getJson('/api/admin/system/status')->assertOk()->json('payload');

        foreach ($payload['indicators'] as $indicator) {
            if ($indicator['key'] === 'admin.process') {
                return $indicator;
            }
        }

        $this->fail('The status endpoint does not list admin.process.');
    }
}
