<?php
class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'layouts/main'): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = app_path('views/' . $view . '.php');
        if (!file_exists($viewFile)) {
            throw new RuntimeException("View not found: {$view}");
        }
        ob_start();
        require $viewFile;
        $content = ob_get_clean();
        require app_path('views/' . $layout . '.php');
    }

    protected function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($payload);
        exit;
    }

    protected function isAjax(): bool
    {
        return strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest'
            || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
    }
}
