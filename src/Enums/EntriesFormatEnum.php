<?php

declare(strict_types=1);

namespace DeepLSDK\Enums;

/**
 * The format in which the glossary entries are provided. Formats currently available:
 * - `tsv` (default) - tab-separated values
 * - `csv` - comma-separated values
 *
 * See [Supported Glossary Formats](/docs/customize/managing-glossaries#entry-formats) for details about each format.
 *
 * Used by:
 * - CreateGlossaryParameters.Entries_format
 * - GlossaryEntriesFormat
 */
enum EntriesFormatEnum: string
{
    case Csv = 'csv';
    case Tsv = 'tsv';
}
