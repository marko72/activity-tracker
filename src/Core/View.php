<?php

declare(strict_types=1);

namespace App\Core;

final class View
{
    private array $shared = [];

    public function __construct(private string $templatesPath)
    {
    }

    public function render(string $template, array $data = []): string
    {
        $content = $this->renderFile($template, $data);

        return $this->renderFile('layout', $data + ['content' => $content]);
    }

    public function partial(string $template, array $data = []): string
    {
        return $this->renderFile($template, $data);
    }

    public function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    private function renderFile(string $template, array $data): string
    {
        $data = [...$this->shared, ...$data];

        extract($data, EXTR_SKIP);
        ob_start();
        
        require $this->templatesPath . '/' . $template . '.php';

        return (string) ob_get_clean();
    }

    public function share(string $key, mixed $value): void 
    {
        $this->shared[$key] = $value;
    }
}