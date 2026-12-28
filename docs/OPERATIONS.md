# DeepL SDK for PHP: operations

[All 66 operations](#operation-index) are available under `DeepLSDK\Api`. Each link opens the generated method, including the argument types and return type. See the [quick start](../README.md#quick-start) to configure a connector.

## DTO imports

Named DTOs follow the schema hierarchy. Inline DTOs follow the route and HTTP verb. See [`Post`](../src/DTOs/V2/Translate/Post.php) in this SDK.

```php
use \DeepLSDK\DTOs\V2\Translate\Post;
```

## Enum example

For [`CreateGlossaryParameters`](../src/DTOs/CreateGlossaryParameters.php), check that `entries_format` is set before comparing it with [`CreateGlossaryParametersEntriesFormat`](../src/Enums/CreateGlossaryParametersEntriesFormat.php). This example uses the wire value `csv`.

```php
use \DeepLSDK\Enums\CreateGlossaryParametersEntriesFormat;

$matches = isset($record->entries_format) && $record->entries_format === CreateGlossaryParametersEntriesFormat::Csv;
```

## Operation index

| Operation | HTTP | Path | Method under `DeepLSDK\Api` |
| --- | --- | --- | --- |
| Create a voice translation job | POST | `/v1/jobs/voice/translate` | [`V1\Jobs\Voice\TranslateApi::post()`](../src/Api/V1/Jobs/Voice/TranslateApi.php#L19) |
| Get voice translation job status | GET | `/v1/jobs/voice/translate/{job_id}` | [`V1\Jobs\Voice\TranslateApi::getByJobId()`](../src/Api/V1/Jobs/Voice/TranslateApi.php#L43) |
| Poll for the evaluation result | GET | `/v1/quality-evaluations/{job_id}` | [`V1\QualityEvaluationsApi::getByJobId()`](../src/Api/V1/QualityEvaluationsApi.php#L26) |
| Get usage statistics as an admin | GET | `/v2/admin/analytics` | [`V2\Admin\AnalyticsApi::get()`](../src/Api/V2/Admin/AnalyticsApi.php#L25) |
| Get custom tag usage statistics as an admin | GET | `/v2/admin/analytics/custom-tags` | [`V2\Admin\Analytics\CustomTagsApi::get()`](../src/Api/V2/Admin/Analytics/CustomTagsApi.php#L25) |
| Get all developer keys as an admin | GET | `/v2/admin/developer-keys` | [`V2\Admin\DeveloperKeysApi::get()`](../src/Api/V2/Admin/DeveloperKeysApi.php#L25) |
| Create a developer key as an admin | POST | `/v2/admin/developer-keys` | [`V2\Admin\DeveloperKeysApi::post()`](../src/Api/V2/Admin/DeveloperKeysApi.php#L50) |
| Deactivate a developer key as an admin | PUT | `/v2/admin/developer-keys/deactivate` | [`V2\Admin\DeveloperKeys\DeactivateApi::put()`](../src/Api/V2/Admin/DeveloperKeys/DeactivateApi.php#L23) |
| Rename a developer key as an admin | PUT | `/v2/admin/developer-keys/label` | [`V2\Admin\DeveloperKeys\LabelApi::put()`](../src/Api/V2/Admin/DeveloperKeys/LabelApi.php#L23) |
| Set developer key usage limits as an admin | PUT | `/v2/admin/developer-keys/limits` | [`V2\Admin\DeveloperKeys\LimitsApi::put()`](../src/Api/V2/Admin/DeveloperKeys/LimitsApi.php#L23) |
| Upload and Translate a Document | POST | `/v2/document` | [`V2\DocumentApi::post()`](../src/Api/V2/DocumentApi.php#L28) |
| Check Document Status | POST | `/v2/document/{document_id}` | [`V2\DocumentApi::postByDocumentId()`](../src/Api/V2/DocumentApi.php#L56) |
| Download Translated Document | POST | `/v2/document/{document_id}/result` | [`V2\Document\ByDocumentId\ResultApi::postByDocumentId()`](../src/Api/V2/Document/ByDocumentId/ResultApi.php#L24) |
| List all Glossaries | GET | `/v2/glossaries` | [`V2\GlossariesApi::get()`](../src/Api/V2/GlossariesApi.php#L30) |
| Create a Glossary | POST | `/v2/glossaries` | [`V2\GlossariesApi::post()`](../src/Api/V2/GlossariesApi.php#L55) |
| Delete a Glossary | DELETE | `/v2/glossaries/{glossary_id}` | [`V2\GlossariesApi::deleteByGlossaryId()`](../src/Api/V2/GlossariesApi.php#L80) |
| Retrieve Glossary Details | GET | `/v2/glossaries/{glossary_id}` | [`V2\GlossariesApi::getByGlossaryId()`](../src/Api/V2/GlossariesApi.php#L103) |
| Retrieve Glossary Entries | GET | `/v2/glossaries/{glossary_id}/entries` | [`V2\Glossaries\ByGlossaryId\EntriesApi::getByGlossaryId()`](../src/Api/V2/Glossaries/ByGlossaryId/EntriesApi.php#L25) |
| List Language Pairs Supported by Glossaries | GET | `/v2/glossary-language-pairs` | [`V2\GlossaryLanguagePairsApi::get()`](../src/Api/V2/GlossaryLanguagePairsApi.php#L23) |
| Retrieve Supported Languages | GET | `/v2/languages` | [`V2\LanguagesApi::get()`](../src/Api/V2/LanguagesApi.php#L24) |
| Request Translation | POST | `/v2/translate` | [`V2\TranslateApi::post()`](../src/Api/V2/TranslateApi.php#L26) |
| Check Usage and Limits | GET | `/v2/usage` | [`V2\UsageApi::get()`](../src/Api/V2/UsageApi.php#L22) |
| Correct text | POST | `/v2/write/correct` | [`V2\Write\CorrectApi::post()`](../src/Api/V2/Write/CorrectApi.php#L25) |
| Improve text | POST | `/v2/write/rephrase` | [`V2\Write\RephraseApi::post()`](../src/Api/V2/Write/RephraseApi.php#L25) |
| List all Glossaries | GET | `/v3/glossaries` | [`V3\GlossariesApi::get()`](../src/Api/V3/GlossariesApi.php#L35) |
| Create a Glossary | POST | `/v3/glossaries` | [`V3\GlossariesApi::post()`](../src/Api/V3/GlossariesApi.php#L60) |
| Delete a Glossary | DELETE | `/v3/glossaries/{glossary_id}` | [`V3\GlossariesApi::deleteByGlossaryId()`](../src/Api/V3/GlossariesApi.php#L85) |
| Retrieve Glossary Details | GET | `/v3/glossaries/{glossary_id}` | [`V3\GlossariesApi::getByGlossaryId()`](../src/Api/V3/GlossariesApi.php#L108) |
| Edit glossary details | PATCH | `/v3/glossaries/{glossary_id}` | [`V3\GlossariesApi::patchByGlossaryId()`](../src/Api/V3/GlossariesApi.php#L135) |
| Deletes the dictionary associated with the given language pair with the given glossary ID. | DELETE | `/v3/glossaries/{glossary_id}/dictionaries` | [`V3\Glossaries\ByGlossaryId\DictionariesApi::deleteByGlossaryId()`](../src/Api/V3/Glossaries/ByGlossaryId/DictionariesApi.php#L22) |
| Replaces or creates a dictionary in the glossary with the specified entries. | PUT | `/v3/glossaries/{glossary_id}/dictionaries` | [`V3\Glossaries\ByGlossaryId\DictionariesApi::putByGlossaryId()`](../src/Api/V3/Glossaries/ByGlossaryId/DictionariesApi.php#L47) |
| Retrieve Glossary Entries | GET | `/v3/glossaries/{glossary_id}/entries` | [`V3\Glossaries\ByGlossaryId\EntriesApi::getByGlossaryId()`](../src/Api/V3/Glossaries/ByGlossaryId/EntriesApi.php#L25) |
| Retrieve Languages | GET | `/v3/languages` | [`V3\LanguagesApi::get()`](../src/Api/V3/LanguagesApi.php#L24) |
| Retrieve Language Resources | GET | `/v3/languages/resources` | [`V3\Languages\ResourcesApi::get()`](../src/Api/V3/Languages/ResourcesApi.php#L23) |
| List all Spoken Terms collections | GET | `/v3/spoken-terms` | [`V3\SpokenTermsApi::get()`](../src/Api/V3/SpokenTermsApi.php#L28) |
| Create Spoken Terms collection | POST | `/v3/spoken-terms` | [`V3\SpokenTermsApi::post()`](../src/Api/V3/SpokenTermsApi.php#L53) |
| Delete Spoken Terms collection | DELETE | `/v3/spoken-terms/{spoken_terms_id}` | [`V3\SpokenTermsApi::deleteBySpokenTermsId()`](../src/Api/V3/SpokenTermsApi.php#L78) |
| Retrieve Spoken Terms collection details | GET | `/v3/spoken-terms/{spoken_terms_id}` | [`V3\SpokenTermsApi::getBySpokenTermsId()`](../src/Api/V3/SpokenTermsApi.php#L101) |
| Edit Spoken Terms collection details | PATCH | `/v3/spoken-terms/{spoken_terms_id}` | [`V3\SpokenTermsApi::patchBySpokenTermsId()`](../src/Api/V3/SpokenTermsApi.php#L128) |
| Retrieve Spoken Terms entries | GET | `/v3/spoken-terms/{spoken_terms_id}/entries` | [`V3\SpokenTerms\BySpokenTermsId\EntriesApi::getBySpokenTermsId()`](../src/Api/V3/SpokenTerms/BySpokenTermsId/EntriesApi.php#L23) |
| Delete a term list | DELETE | `/v3/spoken-terms/{spoken_terms_id}/term-lists` | [`V3\SpokenTerms\BySpokenTermsId\TermListsApi::deleteBySpokenTermsId()`](../src/Api/V3/SpokenTerms/BySpokenTermsId/TermListsApi.php#L20) |
| Replace or create a term list | PUT | `/v3/spoken-terms/{spoken_terms_id}/term-lists` | [`V3\SpokenTerms\BySpokenTermsId\TermListsApi::putBySpokenTermsId()`](../src/Api/V3/SpokenTerms/BySpokenTermsId/TermListsApi.php#L45) |
| List style profiles | GET | `/v3/style_profiles` | [`V3\StyleProfilesApi::get()`](../src/Api/V3/StyleProfilesApi.php#L31) |
| Create a style profile | POST | `/v3/style_profiles` | [`V3\StyleProfilesApi::post()`](../src/Api/V3/StyleProfilesApi.php#L58) |
| Delete a style profile | DELETE | `/v3/style_profiles/{style_profile_id}` | [`V3\StyleProfilesApi::deleteByStyleProfileId()`](../src/Api/V3/StyleProfilesApi.php#L86) |
| Retrieve a style profile | GET | `/v3/style_profiles/{style_profile_id}` | [`V3\StyleProfilesApi::getByStyleProfileId()`](../src/Api/V3/StyleProfilesApi.php#L111) |
| Update a style profile | PATCH | `/v3/style_profiles/{style_profile_id}` | [`V3\StyleProfilesApi::patchByStyleProfileId()`](../src/Api/V3/StyleProfilesApi.php#L138) |
| Retrieve style rule lists | GET | `/v3/style_rules` | [`V3\StyleRulesApi::get()`](../src/Api/V3/StyleRulesApi.php#L31) |
| Create a style rule list | POST | `/v3/style_rules` | [`V3\StyleRulesApi::post()`](../src/Api/V3/StyleRulesApi.php#L58) |
| Delete a style rule list | DELETE | `/v3/style_rules/{style_id}` | [`V3\StyleRulesApi::deleteByStyleId()`](../src/Api/V3/StyleRulesApi.php#L86) |
| Get a style rule list | GET | `/v3/style_rules/{style_id}` | [`V3\StyleRulesApi::getByStyleId()`](../src/Api/V3/StyleRulesApi.php#L111) |
| Update a style rule list's name | PATCH | `/v3/style_rules/{style_id}` | [`V3\StyleRulesApi::patchByStyleId()`](../src/Api/V3/StyleRulesApi.php#L138) |
| Replace configured rules for a style rule list | PUT | `/v3/style_rules/{style_id}/configured_rules` | [`V3\StyleRules\ByStyleId\ConfiguredRulesApi::putByStyleId()`](../src/Api/V3/StyleRules/ByStyleId/ConfiguredRulesApi.php#L23) |
| Create a custom instruction | POST | `/v3/style_rules/{style_id}/custom_instructions` | [`V3\StyleRules\ByStyleId\CustomInstructionsApi::postByStyleId()`](../src/Api/V3/StyleRules/ByStyleId/CustomInstructionsApi.php#L29) |
| Delete a custom instruction | DELETE | `/v3/style_rules/{style_id}/custom_instructions/{instruction_id}` | [`V3\StyleRules\ByStyleId\CustomInstructionsApi::deleteByStyleIdAndInstructionId()`](../src/Api/V3/StyleRules/ByStyleId/CustomInstructionsApi.php#L59) |
| Get a custom instruction | GET | `/v3/style_rules/{style_id}/custom_instructions/{instruction_id}` | [`V3\StyleRules\ByStyleId\CustomInstructionsApi::getByStyleIdAndInstructionId()`](../src/Api/V3/StyleRules/ByStyleId/CustomInstructionsApi.php#L84) |
| Replace a custom instruction | PUT | `/v3/style_rules/{style_id}/custom_instructions/{instruction_id}` | [`V3\StyleRules\ByStyleId\CustomInstructionsApi::putByStyleIdAndInstructionId()`](../src/Api/V3/StyleRules/ByStyleId/CustomInstructionsApi.php#L111) |
| List translation memories | GET | `/v3/translation_memories` | [`V3\TranslationMemoriesApi::get()`](../src/Api/V3/TranslationMemoriesApi.php#L27) |
| Import a translation memory | POST | `/v3/translation_memories/import` | [`V3\TranslationMemories\ImportApi::post()`](../src/Api/V3/TranslationMemories/ImportApi.php#L24) |
| Retrieve an import or export job | GET | `/v3/translation_memories/jobs/{job_id}` | [`V3\TranslationMemories\JobsApi::getByJobId()`](../src/Api/V3/TranslationMemories/JobsApi.php#L23) |
| Delete a translation memory | DELETE | `/v3/translation_memories/{translation_memory_id}` | [`V3\TranslationMemoriesApi::deleteByTranslationMemoryId()`](../src/Api/V3/TranslationMemoriesApi.php#L54) |
| Retrieve a translation memory | GET | `/v3/translation_memories/{translation_memory_id}` | [`V3\TranslationMemoriesApi::getByTranslationMemoryId()`](../src/Api/V3/TranslationMemoriesApi.php#L79) |
| Export a translation memory | POST | `/v3/translation_memories/{translation_memory_id}/export` | [`V3\TranslationMemories\ByTranslationMemoryId\ExportApi::postByTranslationMemoryId()`](../src/Api/V3/TranslationMemories/ByTranslationMemoryId/ExportApi.php#L24) |
| List translation memory segments | GET | `/v3/translation_memories/{translation_memory_id}/segments` | [`V3\TranslationMemories\ByTranslationMemoryId\SegmentsApi::getByTranslationMemoryId()`](../src/Api/V3/TranslationMemories/ByTranslationMemoryId/SegmentsApi.php#L25) |
| Request Reconnection | GET | `/v3/voice/realtime` | [`V3\Voice\RealtimeApi::get()`](../src/Api/V3/Voice/RealtimeApi.php#L26) |
| Get Streaming URL | POST | `/v3/voice/realtime` | [`V3\Voice\RealtimeApi::post()`](../src/Api/V3/Voice/RealtimeApi.php#L53) |
