<?php

declare(strict_types=1);

namespace Dskripchenko\LaravelAdminProcess\Tests\Feature;

use Dskripchenko\LaravelAdmin\Admin;
use Dskripchenko\LaravelAdminProcess\Status\ProcessIncidentsStatusIndicator;
use Dskripchenko\LaravelAdminProcess\Tests\TestCase;

final class ProcessIncidentsStatusIndicatorDisabledTest extends TestCase
{
    protected function defineAdditionalEnvironment($app): void
    {
        parent::defineAdditionalEnvironment($app);
        $app['config']->set('admin-process.indicator.enabled', false);
    }

    public function test_the_indicator_can_be_turned_off(): void
    {
        $this->assertNotContains(ProcessIncidentsStatusIndicator::class, app(Admin::class)->getStatusIndicators());
    }
}
