<?php

declare(strict_types=1);

namespace DeepLSDK\Params\Query\V3\SpokenTerms\BySpokenTermsId\TermLists;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'lang',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'lang' => 'lang',
        ],
    ];

    public string $lang;

    public function __construct(string $lang)
    {
        $this->lang = $lang;
        $this->validateLevel('request');
    }
}
