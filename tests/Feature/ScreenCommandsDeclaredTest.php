<?php

declare(strict_types=1);

namespace Dskripchenko\LaravelAdminProcess\Tests\Feature;

use Dskripchenko\LaravelAdmin\Http\AdminApi;
use Dskripchenko\LaravelAdmin\Http\OpenApi\ScreenCommandSchema;
use Dskripchenko\LaravelAdminProcess\Screens\ProcessDefinitionScreen;
use Dskripchenko\LaravelAdminProcess\Screens\ProcessInstanceScreen;
use Dskripchenko\LaravelAdminProcess\Tests\TestCase;
use Dskripchenko\LaravelApi\Services\Linter\LintIssue;
use Dskripchenko\LaravelApi\Services\Linter\OpenApiLinter;

/**
 * `runMethod` serves every screen, so the reference learns what a command
 * reads from the docblock of its method. Every command of the pack has one.
 */
final class ScreenCommandsDeclaredTest extends TestCase
{
    public function test_every_command_of_a_screen_is_described(): void
    {
        foreach ([ProcessInstanceScreen::class, ProcessDefinitionScreen::class] as $class) {
            $this->assertSame([], ScreenCommandSchema::undeclared($class), $class);
        }
    }

    public function test_the_reference_says_what_an_operator_action_reads(): void
    {
        AdminApi::clearCache();
        $spec = json_decode(json_encode(AdminApi::getOpenApiConfig('admin'), JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR);
        $content = $spec['paths']['/admin/'.ProcessInstanceScreen::slug().'/runMethod']['post']['requestBody']['content'];
        $body = array_values($content)[0]['schema'];

        $this->assertContains('transition', $body['properties']['method']['enum']);
        $transition = collect($body['oneOf'])->firstWhere('title', 'transition');
        $this->assertSame(['instance_id', 'reason', 'state', 'run_exit', 'run_entry'], array_keys($transition['properties']['payload']['properties']));
        $this->assertSame(['instance_id', 'reason', 'state'], $transition['properties']['payload']['required']);
    }

    public function test_the_linter_finds_nothing_to_say(): void
    {
        AdminApi::clearCache();

        $issues = (new OpenApiLinter)->lintVersionList(['admin' => AdminApi::class]);

        $this->assertSame([], array_map(
            static fn (LintIssue $i): string => "{$i->severity} {$i->rule} {$i->where}: {$i->message}",
            $issues,
        ));
    }
}
