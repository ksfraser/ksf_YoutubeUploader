<?php
namespace Ksfraser\YoutubeUploader;

use Ksfraser\YoutubeUploader\Contracts\TokenStoreInterface;
use Ksfraser\YoutubeUploader\Contracts\YoutubeApiClientInterface;

class YoutubeUploadService
{
    /** @var OAuthConfig */
    private $config;
    /** @var TokenStoreInterface */
    private $store;
    /** @var YoutubeApiClientInterface */
    private $api;

    public function __construct(OAuthConfig $config, TokenStoreInterface $store, YoutubeApiClientInterface $api)
    {
        $config->validate();
        $this->config = $config;
        $this->store = $store;
        $this->api = $api;
    }

    public function buildAuthUrl(string $state = ''): string
    {
        return $this->api->buildAuthUrl($this->config, $state);
    }

    public function connect(string $scopeKey, string $code): TokenSet
    {
        $payload = $this->api->exchangeCode($this->config, $code);
        $token = $this->tokenFromPayload($payload, null);
        $this->store->save($scopeKey, $token);
        return $token;
    }

    public function disconnect(string $scopeKey): void
    {
        $this->store->delete($scopeKey);
    }

    /**
     * @param array<string,mixed> $metadata
     * @return array{videoId:string,url:string,status:string}
     */
    public function upload(string $scopeKey, string $filePath, array $metadata = []): array
    {
        $token = $this->store->get($scopeKey);
        if ($token === null) {
            throw new \RuntimeException('No YouTube token for scope: ' . $scopeKey);
        }
        if ($token->isExpired()) {
            if (trim((string)$token->refreshToken) === '') {
                throw new \RuntimeException('No refresh token for scope: ' . $scopeKey);
            }
            $payload = $this->api->refreshToken($this->config, (string)$token->refreshToken);
            $token = $this->tokenFromPayload($payload, $token->refreshToken);
            $this->store->save($scopeKey, $token);
        }
        if (empty($metadata['privacyStatus'])) {
            $metadata['privacyStatus'] = 'private';
        }
        return $this->api->uploadVideo($this->config, $token, $filePath, $metadata);
    }

    /**
     * @param array<string,mixed> $payload
     */
    private function tokenFromPayload(array $payload, ?string $existingRefresh): TokenSet
    {
        if (empty($payload['access_token'])) {
            throw new \RuntimeException('YouTube OAuth payload missing access_token');
        }
        $expiresAt = null;
        if (isset($payload['expires_in'])) {
            $expiresAt = time() + (int)$payload['expires_in'];
        } elseif (isset($payload['created']) && isset($payload['expires_in'])) {
            $expiresAt = (int)$payload['created'] + (int)$payload['expires_in'];
        }
        return new TokenSet(
            (string)$payload['access_token'],
            isset($payload['refresh_token']) ? (string)$payload['refresh_token'] : $existingRefresh,
            $expiresAt,
            isset($payload['scope']) ? (string)$payload['scope'] : null
        );
    }
}
