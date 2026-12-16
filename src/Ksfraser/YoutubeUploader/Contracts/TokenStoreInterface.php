<?php
namespace Ksfraser\YoutubeUploader\Contracts;

use Ksfraser\YoutubeUploader\TokenSet;

interface TokenStoreInterface
{
    public function get(string $scopeKey): ?TokenSet;
    public function save(string $scopeKey, TokenSet $token): void;
    public function delete(string $scopeKey): void;
}
