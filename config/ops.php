<?php

declare(strict_types=1);

/**
 * 运行时运维参数：超时与重试次数。
 *
 * 这些值随部署环境（网络、机器性能、队列负载）变化，必须通过 env 配置，
 * 禁止在业务代码中写死数字。
 */
return [
    'job_tries' => (int) env('JOB_TRIES', 3),

    'job_timeouts' => [
        'merge_upload' => (int) env('JOB_MERGE_UPLOAD_TIMEOUT', 600),
        'file_conversion' => (int) env('JOB_FILE_CONVERSION_TIMEOUT', 600),
        'video_conversion' => (int) env('JOB_VIDEO_CONVERSION_TIMEOUT', 3600),
    ],

    'oss_client' => [
        'timeout' => (int) env('OSS_CLIENT_TIMEOUT', 300),
        'connect_timeout' => (int) env('OSS_CLIENT_CONNECT_TIMEOUT', 30),
    ],

    'sso_http_timeout' => (int) env('SSO_HTTP_TIMEOUT', 10),

    'python_bin' => env('PYTHON_BIN', 'python3'),

    'oss_prefix' => env('OSS_PREFIX', 'academy/dev'),
];
