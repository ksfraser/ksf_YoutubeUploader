<?php
namespace Ksfraser\YoutubeUploader\Contracts;

use Ksfraser\YoutubeUploader\OAuthConfig;
use Ksfraser\YoutubeUploader\TokenSet;

interface YoutubeApiClientInterface
{
    public function buildAuthUrl(OAuthConfig $config, string $state = ''): string;

    /**
     * @return array<string,mixed> token payload
     */
    public function exchangeCode(OAuthConfig $config, string $code): array;

    /**
     * @return array<string,mixed> token payload
     */
    public function refreshToken(OAuthConfig $config, string $refreshToken): array;

    /**
     * @param array<string,mixed> $metadata
     * @return array{videoId:string,url:string,status:string}
     */
    public function uploadVideo(OAuthConfig $config, TokenSet $token, string $filePath, array $metadata = []): array;
}
