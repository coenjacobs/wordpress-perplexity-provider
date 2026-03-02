<?php

declare(strict_types=1);

namespace CoenJacobs\PerplexityProvider\Providers\Sonar;

use CoenJacobs\PerplexityProvider\Dependencies\CoenJacobs\WordPressAiProvider\ModelDirectory\AbstractModelMetadataDirectory;
use WordPress\AiClient\Messages\Enums\ModalityEnum;
use WordPress\AiClient\Providers\Models\DTO\SupportedOption;
use WordPress\AiClient\Providers\Models\Enums\OptionEnum;

class SonarModelMetadataDirectory extends AbstractModelMetadataDirectory
{
    /**
     * Hardcoded Sonar model list. Perplexity has no /models endpoint.
     *
     * @return list<array<string, mixed>>
     */
    public function fetchAllModels(): array
    {
        return [
            ['id' => 'sonar', 'name' => 'Sonar'],
            ['id' => 'sonar-pro', 'name' => 'Sonar Pro'],
            ['id' => 'sonar-reasoning-pro', 'name' => 'Sonar Reasoning Pro'],
            ['id' => 'sonar-deep-research', 'name' => 'Sonar Deep Research'],
        ];
    }

    protected function getModelsApiUrl(): string
    {
        return '';
    }

    /**
     * @param array<string, mixed> $rawModel
     * @return array<string, mixed>|null
     */
    protected function parseModelEntry(array $rawModel): ?array
    {
        return $rawModel;
    }

    /**
     * @param array<string, mixed> $modelData
     * @return list<SupportedOption>
     */
    protected function buildSupportedOptions(array $modelData): array
    {
        return [
            new SupportedOption(OptionEnum::systemInstruction()),
            new SupportedOption(OptionEnum::maxTokens()),
            new SupportedOption(OptionEnum::temperature()),
            new SupportedOption(OptionEnum::topP()),
            new SupportedOption(OptionEnum::frequencyPenalty()),
            new SupportedOption(OptionEnum::presencePenalty()),
            new SupportedOption(OptionEnum::inputModalities(), [[ModalityEnum::text()]]),
            new SupportedOption(OptionEnum::outputModalities(), [[ModalityEnum::text()]]),
        ];
    }
}
