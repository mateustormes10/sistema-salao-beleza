<?php
function layout_app(string $viewFile, array $data = []): void
{
    extract($data);
    ob_start();
    require $viewFile;
    $content = ob_get_clean();
    require BASE_PATH . '/views/layouts/app.php';
}
?>
