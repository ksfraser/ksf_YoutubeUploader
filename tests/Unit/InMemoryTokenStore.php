<?php
namespace Ksfraser\YoutubeUploader\Tests\Unit;

use Ksfraser\YoutubeUploader\Contracts\TokenStoreInterface;
use Ksfraser\YoutubeUploader\TokenSet;

class InMemoryTokenStore implements TokenStoreInterface
{
    /** @var array<string,TokenSet> */
    public $data = [];

    public function get(string $scopeKey): ?TokenSet
    {
        return $this->data[$scopeKey] ?? null;
    }

    public function save(string $scopeKey, TokenSet $token): void
    {
        $this->data[$scopeKey] = $token;
    }

    public function delete(string $scopeKey): void
    {
        unset($this->data[$scopeKey]);
    }
}
