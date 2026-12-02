<?php

declare(strict_types=1);

namespace App\Constants;

/**
 * 文件扩展名分组常量。
 *
 * 这些值属于业务规则，不随部署环境变化，因此用常量而非配置项。
 */
final class FileExtensions
{
    public const CONVERTIBLE_TO_PDF = ['ppt', 'pptx', 'doc', 'docx', 'xls', 'xlsx'];

    public const OFFICE = ['doc', 'docx', 'xls', 'xlsx', 'odt', 'ods', 'odp'];

    /** 需要走 LibreOffice 转 PDF 的扩展名 */
    public const OFFICE_CONVERT = ['doc', 'docx', 'xls', 'xlsx'];

    public const IMAGE = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    private function __construct() {}
}
