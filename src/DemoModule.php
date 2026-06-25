<?php

declare(strict_types=1);

namespace BabelForge\BabelChromeDemoModule;

use BabelForge\BabelChrome\LocalViewer\Module\BabelChromeModuleInterface;
use BabelForge\BabelChrome\LocalViewer\Module\ModuleRequest;
use Symfony\Component\HttpFoundation\Response;

/**
 * Renders a minimal installable module page.
 */
final class DemoModule implements BabelChromeModuleInterface
{
    /**
     * Handles one demo module request.
     *
     * @param ModuleRequest $request the module request context
     *
     * @return Response the rendered demo response
     */
    public function handle(ModuleRequest $request): Response
    {
        $title = htmlspecialchars($request->module->name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $moduleId = htmlspecialchars($request->module->id, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $route = htmlspecialchars($request->route, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $sourceUrl = htmlspecialchars($request->context->sourceUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $assetUrl = htmlspecialchars($request->context->moduleAssetUrl($request->module, 'styles/demo.css'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $time = htmlspecialchars(new \DateTimeImmutable()->format(\DateTimeInterface::ATOM), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        return new Response(<<<HTML
            <!doctype html>
            <html lang="en">
            <head>
                <meta charset="utf-8">
                <title>{$title}</title>
                <link rel="stylesheet" href="{$assetUrl}">
            </head>
            <body>
                <main>
                    <h1>{$title}</h1>
                    <p>This page is served by an installed BabelChrome PHP module with its own local vendor directory.</p>
                    <dl>
                        <dt>Module</dt>
                        <dd>{$moduleId}</dd>
                        <dt>Route</dt>
                        <dd>{$route}</dd>
                        <dt>Rendered at</dt>
                        <dd>{$time}</dd>
                        <dt>Source URL</dt>
                        <dd>{$sourceUrl}</dd>
                    </dl>
                </main>
            </body>
            </html>
            HTML, Response::HTTP_OK, ['Content-Type' => 'text/html; charset=utf-8']);
    }
}
