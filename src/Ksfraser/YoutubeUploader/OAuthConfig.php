<?php
namespace Ksfraser\YoutubeUploader;

class OAuthConfig
{
    /** @var string */
    public $clientId;
    /** @var string */
    public $clientSecret;
    /** @var string */
    public $redirectUri;
    /** @var array<int,string> */
    public $scopes;

    public function __construct(string $clientId, string $clientSecret, string $redirectUri, array $scopes = [])
    {
        $this->clientId = $clientId;
        $this->clientSecret = $clientSecret;
        $this->redirectUri = $redirectUri;
        $this->scopes = $scopes ?: ['https://www.googleapis.com/auth/youtube.upload'];
    }

    public function validate(): void
    {
        foreach (['clientId', 'clientSecret', 'redirectUri'] as $field) {
            if (trim((string)$this->$field) === '') {
                throw new \InvalidArgumentException('Missing OAuth config: ' . $field);
            }
        }
        if (empty($this->scopes)) {
            throw new \InvalidArgumentException('Missing OAuth scopes');
        }
    }
}
