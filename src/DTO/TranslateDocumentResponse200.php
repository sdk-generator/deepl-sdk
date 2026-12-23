<?php
declare(strict_types=1);

namespace DeepLSDK\DTO;

use \SDKRuntime\Models\DTO;

final class TranslateDocumentResponse200 extends DTO
{
    public string $document_id;

    public string $document_key;

    public string $quality_evaluation_job_id;
}
