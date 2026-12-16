<?php
namespace Ksfraser\YoutubeUploader\Tests\Integration;

use PHPUnit\Framework\TestCase;
use Ksfraser\YoutubeUploader\OAuthConfig;
use Ksfraser\YoutubeUploader\TokenSet;
use Ksfraser\YoutubeUploader\YoutubeUploadService;
use Ksfraser\YoutubeUploader\Tests\Unit\InMemoryTokenStore;
use Ksfraser\YoutubeUploader\Tests\Unit\FakeYoutubeApiClient;

class UploadFlowIntegrationTest extends TestCase
{
    public function testConnectThenUploadFlowUsesSelectedScope(): void
    {
        $config = new OAuthConfig('id', 'secret', 'https://app/callback');
        $store = new InMemoryTokenStore();
        $api = new FakeYoutubeApiClient();
        $api->exchangePayload = ['access_token' => 'access1', 'refresh_token' => 'refresh1', 'expires_in' => 3600];
        $api->uploadResult = ['videoId' => 'vid999', 'url' => 'https://www.youtube.com/watch?v=vid999', 'status' => 'private'];

        $svc = new YoutubeUploadService($config, $store, $api);
        $svc->connect('company:1', 'auth-code');

        $tmp = tempnam(sys_get_temp_dir(), 'yt');
        file_put_contents($tmp, 'video-bytes');
        $res = $svc->upload('company:1', $tmp, ['title' => 'Demo', 'privacyStatus' => 'private']);
        unlink($tmp);

        $this->assertSame('vid999', $res['videoId']);
        $this->assertSame('company:1', array_key_exists('company:1', $store->data) ? 'company:1' : '');
        $this->assertSame('refresh1', $store->get('company:1')->refreshToken);
    }

    public function testUserScopeIsIndependentFromCompanyScope(): void
    {
        $config = new OAuthConfig('id', 'secret', 'https://app/callback');
        $store = new InMemoryTokenStore();
        $api = new FakeYoutubeApiClient();
        $store->save('company:1', new TokenSet('companyTok', 'r1', time() + 3600));
        $store->save('user:1:7', new TokenSet('userTok', 'r2', time() + 3600));

        $svc = new YoutubeUploadService($config, $store, $api);
        $tmp = tempnam(sys_get_temp_dir(), 'yt');
        file_put_contents($tmp, 'video-bytes');
        $svc->upload('user:1:7', $tmp, ['title' => 'Demo']);
        unlink($tmp);

        $this->assertSame('userTok', $api->lastUpload['token']->accessToken);
    }
}
