<?php
namespace Ksfraser\YoutubeUploader;

class TokenSet
{
    /** @var string */
    public $accessToken;
    /** @var string|null */
    public $refreshToken;
    /** @var int|null epoch seconds */
    public $expiresAt;
    /** @var string|null */
    public $scope;

    public function __construct(string $accessToken, ?string $refreshToken = null, ?int $expiresAt = null, ?string $scope = null)
    {
        $this->accessToken = $accessToken;
        $this->refreshToken = $refreshToken;
        $this->expiresAt = $expiresAt;
        $this->scope = $scope;
    }

    public function isExpired(int $now = null): bool
    {
        if ($this->expiresAt === null) {
            return false;
        }
        $now = $now ?? time();
        return $now >= ($this->expiresAt - 30);
    }
}
