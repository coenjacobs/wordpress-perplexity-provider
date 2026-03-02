<?php

declare(strict_types=1);

namespace CoenJacobs\PerplexityProvider\Providers\Sonar\Models;

use CoenJacobs\PerplexityProvider\Providers\Sonar\SonarProvider;
use CoenJacobs\PerplexityProvider\Dependencies\CoenJacobs\WordPressAiProvider\Models\OpenAiCompatible\TextGenerationModel;
use WordPress\AiClient\Providers\Http\DTO\Request;
use WordPress\AiClient\Providers\Http\Enums\HttpMethodEnum;

/**
 * OpenAI-compatible text generation model for Perplexity Sonar.
 */
class OpenAiCompatibleTextGenerationModel extends TextGenerationModel
{
    protected function createRequest(
        HttpMethodEnum $method,
        string $path,
        array $headers = [],
        $data = null
    ): Request {
        return new Request($method, SonarProvider::url($path), $headers, $data, $this->getRequestOptions());
    }
}
