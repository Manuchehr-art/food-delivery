<?php
namespace App\Core;

final class View
{
    public function __construct(private string $viewsPath) {}

    public function render(string $template, array $data = [], ?string $layout = 'layout'): string
    {
        $content = $this->renderFile($template, $data);
        if ($layout === null) {
            return $content;
        }
        return $this->renderFile($layout, $data + ['content' => $content]);
    }

    private function renderFile(string $template, array $data): string
    {
        $file = $this->viewsPath . '/' . $template . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException("Шаблон не найден: {$template}");
        }
        // Превращает массив $data в переменные ($title, $restaurants и т.д.)
        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return (string) ob_get_clean();
    }

    // Защита от XSS: экранирует < > " ' &
    public function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    // Формирует правильный URL с учётом базового пути
    public function url(string $path = '/'): string
    {
        $basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
        return $basePath . $path;
    }
}