<?php
namespace Ksfraser\YoutubeUploader\Tests\Unit;

use Ksfraser\YoutubeUploader\Contracts\YoutubeApiClientInterface;
use Ksfraser\YoutubeUploader\OAuthConfig;
use Ksfraser\YoutubeUploader\TokenSet;

class FakeYoutubeApiClient implements YoutubeApiClientInterface
{
    public $authUrl = 'https://example.test/auth';
    public $exchangePayload = [];
    public $refreshPayload = [];
    public $uploadResult = ['videoId' => 'abc123', 'url' => 'https://www.youtube.com/watch?v=abc123', 'status' => 'private'];
    public $lastUpload = null;
    public $exchangeCalls = 0;
    public $refreshCalls = 0;

    public function buildAuthUrl(OAuthConfig $config, string $state = ''): string
    {
        return $this->authUrl . '?state=' . rawurlencode($state) . '&client_id=' . rawurlencode($config->clientId);
    }

    public function exchangeCode(OAuthConfig $config, string $code): array
    {
        $this->exchangeCalls++;
        $this->lastCode = $code;
        return $this->exchangePayload;
    }

    public function refreshToken(OAuthConfig $config, string $refreshToken): array
    {
        $this->refreshCalls++;
        $this->lastRefreshToken = $refreshToken;
        return $this->refreshPayload;
    }

    public function uploadVideo(OAuthConfig $config, TokenSet $token, string $filePath, array $metadata = []): array
    {
        $this->lastUpload = compact('token', 'filePath', 'metadata');
        return $this->uploadResult;
    }
}
