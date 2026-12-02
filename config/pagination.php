<?php

declare(strict_types=1);

/**
 * 列表分页默认值。接口仍可通过 per_page 覆盖，但不得在控制器中写死数字。
 */
return [
    'default' => (int) env('PAGINATION_DEFAULT', 15),
    'large' => (int) env('PAGINATION_LARGE', 20),
    'small' => (int) env('PAGINATION_SMALL', 10),
    'series' => (int) env('PAGINATION_SERIES', 12),
    'max' => (int) env('PAGINATION_MAX', 100),
];
