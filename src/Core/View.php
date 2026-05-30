<?php

declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function render(string $template, array $data = []): void
    {
        $data['authUser'] = Session::get('user');
        $data['flash'] = Session::allFlash();
        extract($data, EXTR_SKIP);
        require __DIR__ . '/../../templates/' . $template;
    }
}
