<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Response;

class PagePreviewController extends Controller
{
    public function show(Page $page): Response
    {
        $html = $page->html ?? '';
        $css = $page->css ?? '';
        $js = $page->js ?? '';

        $content = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$page->name}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        {$css}
    </style>
</head>
<body>
    {$html}
    <script>
        {$js}
    </script>
</body>
</html>
HTML;

        return response($content)->header('Content-Type', 'text/html');
    }
}
