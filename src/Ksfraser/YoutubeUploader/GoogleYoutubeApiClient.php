<?php
namespace Ksfraser\YoutubeUploader;

use Google\Client;
use Google\Service\YouTube;
use Google\Service\YouTube\Video;
use Google\Service\YouTube\VideoSnippet;
use Google\Service\YouTube\VideoStatus;
use Google\Http\MediaFileUpload;
use Ksfraser\YoutubeUploader\Contracts\YoutubeApiClientInterface;

class GoogleYoutubeApiClient implements YoutubeApiClientInterface
{
    public function buildAuthUrl(OAuthConfig $config, string $state = ''): string
    {
        $config->validate();
        $client = $this->makeClient($config);
        $client->setAccessType('offline');
        $client->setPrompt('consent');
        $client->setIncludeGrantedScopes(true);
        if ($state !== '') {
            $client->setState($state);
        }
        return $client->createAuthUrl();
    }

    public function exchangeCode(OAuthConfig $config, string $code): array
    {
        $config->validate();
        if (trim($code) === '') {
            throw new \InvalidArgumentException('Missing authorization code');
        }
        $client = $this->makeClient($config);
        $token = $client->fetchAccessTokenWithAuthCode($code);
        if (!is_array($token) || isset($token['error'])) {
            $msg = is_array($token) ? ($token['error_description'] ?? $token['error'] ?? 'OAuth error') : 'OAuth error';
            throw new \RuntimeException('YouTube OAuth failed: ' . $msg);
        }
        return $token;
    }

    public function refreshToken(OAuthConfig $config, string $refreshToken): array
    {
        $config->validate();
        if (trim($refreshToken) === '') {
            throw new \InvalidArgumentException('Missing refresh token');
        }
        $client = $this->makeClient($config);
        $token = $client->fetchAccessTokenWithRefreshToken($refreshToken);
        if (!is_array($token) || isset($token['error'])) {
            $msg = is_array($token) ? ($token['error_description'] ?? $token['error'] ?? 'OAuth error') : 'OAuth error';
            throw new \RuntimeException('YouTube token refresh failed: ' . $msg);
        }
        if (empty($token['refresh_token'])) {
            $token['refresh_token'] = $refreshToken;
        }
        return $token;
    }

    public function uploadVideo(OAuthConfig $config, TokenSet $token, string $filePath, array $metadata = []): array
    {
        $config->validate();
        if (!is_file($filePath) || !is_readable($filePath)) {
            throw new \InvalidArgumentException('Video file not readable: ' . $filePath);
        }
        $client = $this->makeClient($config);
        $client->setAccessToken($this->tokenSetToArray($token));

        $youtube = new YouTube($client);
        $snippet = new VideoSnippet();
        $snippet->setTitle((string)($metadata['title'] ?? basename($filePath)));
        $snippet->setDescription((string)($metadata['description'] ?? ''));
        $snippet->setCategoryId((string)($metadata['categoryId'] ?? '22'));

        $status = new VideoStatus();
        $status->privacyStatus = (string)($metadata['privacyStatus'] ?? 'private');

        $video = new Video();
        $video->setSnippet($snippet);
        $video->setStatus($status);

        $chunkSizeBytes = (int)($metadata['chunkSizeBytes'] ?? (1024 * 1024));
        $mime = (string)($metadata['mimeType'] ?? 'video/*');
        $client->setDefer(true);
        $insert = $youtube->videos->insert('status,snippet', $video);
        $media = new MediaFileUpload($client, $insert, $mime, null, true, $chunkSizeBytes);
        $media->setFileSize(filesize($filePath));

        $result = false;
        $handle = fopen($filePath, 'rb');
        if ($handle === false) {
            throw new \RuntimeException('Unable to open video file');
        }
        while (!$result && !feof($handle)) {
            $chunk = fread($handle, $chunkSizeBytes);
            $result = $media->nextChunk($chunk);
        }
        fclose($handle);
        $client->setDefer(false);

        if (!is_object($result) || !method_exists($result, 'getId') || !$result->getId()) {
            throw new \RuntimeException('YouTube upload failed: missing video id');
        }
        $videoId = (string)$result->getId();
        $privacy = 'private';
        if (method_exists($result, 'getStatus') && $result->getStatus() && method_exists($result->getStatus(), 'getPrivacyStatus')) {
            $privacy = (string)($result->getStatus()->getPrivacyStatus() ?: $privacy);
        }
        return [
            'videoId' => $videoId,
            'url' => 'https://www.youtube.com/watch?v=' . rawurlencode($videoId),
            'status' => $privacy,
        ];
    }

    private function makeClient(OAuthConfig $config): Client
    {
        $client = new Client();
        $client->setClientId($config->clientId);
        $client->setClientSecret($config->clientSecret);
        $client->setRedirectUri($config->redirectUri);
        $client->setScopes($config->scopes);
        return $client;
    }

    /** @return array<string,mixed> */
    private function tokenSetToArray(TokenSet $token): array
    {
        $data = ['access_token' => $token->accessToken];
        if ($token->refreshToken !== null) {
            $data['refresh_token'] = $token->refreshToken;
        }
        if ($token->expiresAt !== null) {
            $data['expires_in'] = max(0, $token->expiresAt - time());
            $data['created'] = time();
        }
        if ($token->scope !== null) {
            $data['scope'] = $token->scope;
        }
        return $data;
    }
}
