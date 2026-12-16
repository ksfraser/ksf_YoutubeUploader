<?php
namespace Ksfraser\YoutubeUploader\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Ksfraser\YoutubeUploader\OAuthConfig;
use Ksfraser\YoutubeUploader\TokenSet;
use Ksfraser\YoutubeUploader\YoutubeUploadService;

class YoutubeUploadServiceTest extends TestCase
{
    private function makeService($store = null, $api = null): array
    {
        $config = new OAuthConfig('id', 'secret', 'https://app/callback');
        $store = $store ?? new InMemoryTokenStore();
        $api = $api ?? new FakeYoutubeApiClient();
        return [new YoutubeUploadService($config, $store, $api), $store, $api, $config];
    }

    public function testBuildAuthUrlDelegates(): void
    {
        [$svc, , $api] = $this->makeService();
        $url = $svc->buildAuthUrl('xyz');
        $this->assertStringContainsString('state=xyz', $url);
        $this->assertStringContainsString('client_id=id', $url);
    }

    public function testConnectStoresToken(): void
    {
        [$svc, $store, $api] = $this->makeService();
        $api->exchangePayload = ['access_token' => 'a1', 'refresh_token' => 'r1', 'expires_in' => 3600];
        $token = $svc->connect('company:1', 'code123');
        $this->assertSame('a1', $token->accessToken);
        $this->assertSame('r1', $store->get('company:1')->refreshToken);
    }

    public function testUploadMissingTokenThrows(): void
    {
        [$svc] = $this->makeService();
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('No YouTube token for scope');
        $svc->upload('user:1:2', __FILE__);
    }

    public function testUploadUsesStoredTokenAndDefaultsPrivate(): void
    {
        [$svc, $store, $api] = $this->makeService();
        $store->save('company:1', new TokenSet('tok', 'ref', time() + 3600));
        $tmp = tempnam(sys_get_temp_dir(), 'yt');
        file_put_contents($tmp, 'video');
        $res = $svc->upload('company:1', $tmp, ['title' => 'T']);
        unlink($tmp);
        $this->assertSame('abc123', $res['videoId']);
        $this->assertSame('private', $api->lastUpload['metadata']['privacyStatus']);
        $this->assertSame('T', $api->lastUpload['metadata']['title']);
    }

    public function testUploadRefreshesExpiredToken(): void
    {
        [$svc, $store, $api] = $this->makeService();
        $store->save('user:1:9', new TokenSet('old', 'refresh1', time() - 10));
        $api->refreshPayload = ['access_token' => 'new', 'expires_in' => 3600];
        $tmp = tempnam(sys_get_temp_dir(), 'yt');
        file_put_contents($tmp, 'video');
        $svc->upload('user:1:9', $tmp, ['title' => 'T']);
        unlink($tmp);
        $this->assertSame(1, $api->refreshCalls);
        $this->assertSame('new', $store->get('user:1:9')->accessToken);
        $this->assertSame('refresh1', $store->get('user:1:9')->refreshToken);
    }

    public function testDisconnectDeletesToken(): void
    {
        [$svc, $store] = $this->makeService();
        $store->save('company:1', new TokenSet('tok', 'ref', time() + 3600));
        $svc->disconnect('company:1');
        $this->assertNull($store->get('company:1'));
    }
}
