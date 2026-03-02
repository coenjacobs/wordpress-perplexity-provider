<?php

declare(strict_types=1);

namespace CoenJacobs\PerplexityProvider\Providers\Sonar;

use CoenJacobs\PerplexityProvider\Plugin;
use CoenJacobs\PerplexityProvider\Providers\Sonar\Models\OpenAiCompatibleTextGenerationModel;
use CoenJacobs\PerplexityProvider\Dependencies\CoenJacobs\WordPressAiProvider\Provider\ApiKeyProviderAvailability;
use RuntimeException;
use WordPress\AiClient\Providers\ApiBasedImplementation\AbstractApiProvider;
use WordPress\AiClient\Providers\Contracts\ModelMetadataDirectoryInterface;
use WordPress\AiClient\Providers\Contracts\ProviderAvailabilityInterface;
use WordPress\AiClient\Providers\DTO\ProviderMetadata;
use WordPress\AiClient\Providers\Enums\ProviderTypeEnum;
use WordPress\AiClient\Providers\Http\Enums\RequestAuthenticationMethod;
use WordPress\AiClient\Providers\Models\Contracts\ModelInterface;
use WordPress\AiClient\Providers\Models\DTO\ModelMetadata;

class SonarProvider extends AbstractApiProvider
{
    protected static function baseUrl(): string
    {
        return 'https://api.perplexity.ai';
    }

    protected static function createProviderMetadata(): ProviderMetadata
    {
        return new ProviderMetadata(
            'perplexity-sonar',
            'Perplexity Sonar',
            ProviderTypeEnum::cloud(),
            'https://docs.perplexity.ai',
            RequestAuthenticationMethod::apiKey(),
        );
    }

    protected static function createProviderAvailability(): ProviderAvailabilityInterface
    {
        return new ApiKeyProviderAvailability(Plugin::providerConfig());
    }

    protected static function createModelMetadataDirectory(): ModelMetadataDirectoryInterface
    {
        return new SonarModelMetadataDirectory(Plugin::providerConfig());
    }

    /**
     * Create the appropriate model class for a Sonar model.
     */
    protected static function createModel(
        ModelMetadata $modelMetadata,
        ProviderMetadata $providerMetadata
    ): ModelInterface {
        foreach ($modelMetadata->getSupportedCapabilities() as $capability) {
            if ($capability->isTextGeneration()) {
                return new OpenAiCompatibleTextGenerationModel($modelMetadata, $providerMetadata);
            }
        }

        throw new RuntimeException(
            sprintf('No supported capabilities found for model "%s".', $modelMetadata->getId())
        );
    }
}
