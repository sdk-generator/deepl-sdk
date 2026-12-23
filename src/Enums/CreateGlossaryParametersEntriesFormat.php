<?php
declare(strict_types=1);

namespace DeepLSDK\Enums;

enum CreateGlossaryParametersEntriesFormat: string
{
    case Csv = 'csv';
    case Tsv = 'tsv';
}
