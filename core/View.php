<?php
declare(strict_types=1);

final class View {
    public static function render(
        string $view,
        array $data = [],
        array $styles = [],
        array $scripts = []
    ) : void {
        $path = BASE_PATH . '/' . $view . '.php';

        if(!is_file($path)) {
            throw new RuntimeException("View not found: $view");
        }

        extract($data, EXTR_SKIP);
        ob_start();

        try {
            require_once $path;
            $content = ob_get_clean();
        } catch(Throwable $e) {
            ob_end_clean();
            throw $e;
        }

        $styles = array_merge(['/global.css'], $styles);

        require_once BASE_PATH . '/layouts/main.php';
    }
}
