<?php

declare(strict_types=1);

namespace BabelForge\BabelChromeDemoModule\Tests;

use BabelForge\BabelChrome\LocalViewer\Module\ModuleManifest;
use BabelForge\BabelChrome\LocalViewer\Module\ModuleRequest;
use BabelForge\BabelChrome\LocalViewer\Module\ModuleRuntimeContext;
use BabelForge\BabelChromeDemoModule\DemoModule;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tests the demo module runtime entrypoint.
 */
final class DemoModuleTest extends TestCase
{
    /**
     * Verifies that the demo module renders a valid HTML response.
     */
    public function testHandleRendersDemoPage(): void
    {
        $response = new DemoModule()->handle(new ModuleRequest(
            new ModuleManifest('babelforge.demo-module', 'Demo Module', '1.0.0'),
            'demo',
            Request::create('/demo'),
            new ModuleRuntimeContext('http://127.0.0.1:12345', 'test-token', 'babelchrome://module/demo'),
        ));

        self::assertSame(Response::HTTP_OK, $response->getStatusCode());
        self::assertStringContainsString('Demo Module', (string) $response->getContent());
        self::assertStringContainsString('/module/babelforge.demo-module/assets/styles/demo.css', (string) $response->getContent());
    }
}
