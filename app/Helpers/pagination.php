<?php

declare(strict_types=1);

if (!function_exists('stokku_paginate')) {
    function stokku_paginate(
        array $items,
        string $id,
        string $label,
        int $perPage = 10,
        ?int $page = null
    ): array {
        $total = count($items);
        $perPage = max(1, $perPage);
        $totalPages = max(1, (int) ceil($total / $perPage));

        if ($page === null) {
            $rawPage = $_GET['page'] ?? 1;
            $currentPage = is_numeric($rawPage) ? (int) $rawPage : 1;
        } else {
            $currentPage = $page;
        }

        $currentPage = max(1, min($currentPage, $totalPages));
        $offset = ($currentPage - 1) * $perPage;

        return [
            'id'         => $id,
            'label'      => $label,
            'perPage'    => $perPage,
            'page'       => $currentPage,
            'totalPages' => $totalPages,
            'total'      => $total,
            'offset'     => $offset,
            'items'      => array_slice($items, $offset, $perPage),
        ];
    }
}

if (!function_exists('stokku_paginate_meta')) {
    function stokku_paginate_meta(
        int $total,
        string $id,
        string $label,
        int $perPage = 10,
        ?int $page = null
    ): array {
        $perPage = max(1, $perPage);
        $totalPages = max(1, (int) ceil($total / $perPage));

        if ($page === null) {
            $rawPage = $_GET['page'] ?? 1;
            $currentPage = is_numeric($rawPage) ? (int) $rawPage : 1;
        } else {
            $currentPage = $page;
        }

        $currentPage = max(1, min($currentPage, $totalPages));
        $offset = ($currentPage - 1) * $perPage;

        return [
            'id'         => $id,
            'label'      => $label,
            'perPage'    => $perPage,
            'page'       => $currentPage,
            'totalPages' => $totalPages,
            'total'      => $total,
            'offset'     => $offset,
            'items'      => [],
        ];
    }
}

if (!function_exists('stokku_pagination_url')) {
    function stokku_pagination_url(int $page): string
    {
        $query = $_GET;

        if ($page > 1) {
            $query['page'] = $page;
        } else {
            unset($query['page']);
        }

        $queryString = http_build_query($query);
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

        return $path . ($queryString === '' ? '' : '?' . $queryString);
    }
}
