<?php

declare(strict_types=1);

namespace CoenJacobs\PerplexityProvider;

use CoenJacobs\PerplexityProvider\Admin\SettingsPage;
use CoenJacobs\PerplexityProvider\Providers\Sonar\SonarProvider;
use CoenJacobs\PerplexityProvider\Providers\Sonar\SonarSettings;
use CoenJacobs\PerplexityProvider\Dependencies\CoenJacobs\WordPressAiProvider\Provider\AbstractProviderPlugin;
use CoenJacobs\PerplexityProvider\Dependencies\CoenJacobs\WordPressAiProvider\Provider\ProviderConfig;

class Plugin extends AbstractProviderPlugin
{
    /** @var static|null */
    protected static $instance = null;

    private static ProviderConfig $providerConfig;

    public static function providerConfig(): ProviderConfig
    {
        if (!isset(self::$providerConfig)) {
            self::$providerConfig = new ProviderConfig([
                'providerId' => 'perplexity-sonar',
                'providerName' => 'Perplexity Sonar',
                'envVarName' => 'PERPLEXITY_SONAR_API_KEY',
                'constantName' => 'PERPLEXITY_SONAR_API_KEY',
                'enabledModelsOption' => 'perplexity_sonar_enabled_models',
                'modelsTransientKey' => 'perplexity_sonar_models_raw',
                'errorTransientKey' => 'perplexity_sonar_models_fetch_error',
                'refreshQueryParam' => 'perplexity_refresh_models',
                'refreshNonceAction' => 'perplexity_refresh_models',
                'pageSlug' => 'perplexity-provider',
                'optionGroup' => 'perplexity-provider',
                'sectionId' => 'perplexity_sonar',
                'sectionTitle' => 'Perplexity Sonar',
                'sectionDescriptionHtml' => '<p>Get your API key from '
                    . '<a href="https://docs.perplexity.ai" target="_blank" rel="noopener noreferrer">'
                    . 'docs.perplexity.ai</a>.</p>',
                'pageTitle' => 'Perplexity',
                'menuTitle' => 'Perplexity',
                'infoCardTitle' => 'About Perplexity',
                'infoCardDescription' => 'Perplexity Sonar: search-augmented AI models for real-time, accurate answers.',
                'websiteUrl' => 'https://www.perplexity.ai',
                'websiteLinkText' => 'Perplexity Website',
            ]);
        }

        return self::$providerConfig;
    }

    protected function getConfig(): ProviderConfig
    {
        return self::providerConfig();
    }

    protected function getProviderClass(): string
    {
        return SonarProvider::class;
    }

    protected function createSettingsPage()
    {
        return new SettingsPage(self::providerConfig());
    }

    protected function createSettings()
    {
        return new SonarSettings(self::providerConfig());
    }
}
