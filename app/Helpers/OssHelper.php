<?php

declare(strict_types=1);

namespace App\Helpers;

use OSS\OssClient;

final class OssHelper
{
    /** 历史默认域名与 bucket，仅在配置缺失时兜底 */
    private const DEFAULT_CDN_DOMAIN = 'rh-wh.oss-cn-shanghai.aliyuncs.com';

    private const DEFAULT_BUCKET = 'rh-wh';

    private function __construct() {}

    /**
     * 获取 OSS 路径前缀
     */
    public static function getPrefix(): string
    {
        return (string) config('ops.oss_prefix');
    }

    /**
     * 生成 OSS 完整路径
     */
    public static function path(string $type, string $fileName): string
    {
        $prefix = self::getPrefix();
        $typeDir = self::getTypeDirectory($type);

        // 简化路径：academy/dev/documents/202606/xxx.pdf
        return $prefix.'/'.$typeDir.'/'.date('Ym').'/'.$fileName;
    }

    /**
     * 根据文件类型获取目录名
     */
    public static function getTypeDirectory(string $type): string
    {
        return match ($type) {
            'video' => 'videos',
            'document' => 'documents',
            'image' => 'images',
            'attachment' => 'attachments',
            'cover' => 'covers',
            'logo' => 'logos',
            'exam' => 'exams',
            default => 'others'
        };
    }

    /**
     * 获取 OSS 完整 URL
     */
    public static function url(string $path): string
    {
        $domain = config('filesystems.disks.oss.cdn_domain', self::DEFAULT_CDN_DOMAIN);
        $ssl = config('filesystems.disks.oss.ssl', true);
        $protocol = $ssl ? 'https' : 'http';

        return $protocol.'://'.$domain.'/'.$path;
    }

    /**
     * 获取 OSS 客户端实例
     */
    public static function getClient(): OssClient
    {
        $client = new OssClient(
            config('filesystems.disks.oss.access_key_id'),
            config('filesystems.disks.oss.access_key_secret'),
            config('filesystems.disks.oss.endpoint')
        );
        $client->setTimeout((int) config('ops.oss_client.timeout'));
        $client->setConnectTimeout((int) config('ops.oss_client.connect_timeout'));
        $client->setUseSSL(true); // 强制使用 HTTPS

        return $client;
    }

    /**
     * 获取 Bucket 名称
     */
    public static function getBucket(): string
    {
        return config('filesystems.disks.oss.bucket', self::DEFAULT_BUCKET);
    }
}
