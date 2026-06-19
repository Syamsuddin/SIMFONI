<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;
use Throwable;

/**
 * Plain-PHP template renderer.
 *
 * Templates live under templates/ and use the global helpers (e(), url(),
 * csrf_field(), auth(), partial(), component(), ...). render() compiles the
 * page template into $content, then renders it inside the given layout.
 */
final class View
{
    private readonly string $templateDir;

    public function __construct(string $templateDir)
    {
        $this->templateDir = rtrim($templateDir, '/\\');
    }

    /**
     * Render a page template, optionally wrapped in a layout.
     *
     * @param array<string,mixed> $data
     */
    public function render(string $template, array $data = [], ?string $layout = 'layouts/app'): string
    {
        $content = $this->renderFile($template, $data);

        if ($layout === null || $layout === '') {
            return $content;
        }

        return $this->renderFile($layout, array_merge($data, ['content' => $content]));
    }

    /**
     * Render a partial template fragment.
     *
     * @param array<string,mixed> $data
     */
    public function partial(string $name, array $data = []): string
    {
        return $this->renderFile($name, $data);
    }

    /**
     * Render a template file in isolation and capture its output.
     *
     * @param array<string,mixed> $data
     */
    private function renderFile(string $template, array $data): string
    {
        $path = $this->resolve($template);
        if (!is_file($path)) {
            throw new RuntimeException('Template tidak ditemukan: ' . $template);
        }

        $level = ob_get_level();
        ob_start();
        try {
            (static function (string $__path, array $__data): void {
                extract($__data, EXTR_SKIP);
                require $__path;
            })($path, $data);
        } catch (Throwable $e) {
            while (ob_get_level() > $level) {
                ob_end_clean();
            }
            throw $e;
        }

        $output = ob_get_clean();

        return $output === false ? '' : $output;
    }

    /**
     * Resolve a template name to an absolute, sandboxed path inside templateDir.
     */
    private function resolve(string $template): string
    {
        $relative = ltrim(str_replace('\\', '/', $template), '/');
        // Disallow path traversal out of the template directory.
        $relative = str_replace('..', '', $relative);

        return $this->templateDir . '/' . $relative . '.php';
    }
}
