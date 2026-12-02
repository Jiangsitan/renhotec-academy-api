<?php

declare(strict_types=1);

namespace App\Enums;

enum CourseType: string
{
    case Document = 'document';
    case Video = 'video';
}
