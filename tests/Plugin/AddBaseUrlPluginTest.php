<?php

namespace Tests\Plugin;

use PHPUnit\Framework\TestCase;
use ShipStream\Ups\Plugin\AddBaseUrlPlugin;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

/** @covers \ShipStream\Ups\Plugin\AddBaseUrlPlugin */
final class AddBaseUrlPluginTest extends TestCase
{
    /**
     * @dataProvider urls
     */
    public function testItResolvesRequestUrlsAgainstTheBaseUrl(string $url, string $expected)
    {
        $requested = null;
        $mock = new MockHttpClient(function (string $method, string $url) use (&$requested) {
            $requested = $url;
            return new MockResponse();
        });

        (new AddBaseUrlPlugin('https://example.com:8443/api'))($mock)->request('GET', $url);

        self::assertSame($expected, $requested);
    }

    public static function urls(): array
    {
        return [
            'api path' => ['/foo/v1/bar?a=1&b=2', 'https://example.com:8443/api/foo/v1/bar?a=1&b=2'],
            'path already under the base path' => ['/api/foo', 'https://example.com:8443/api/foo'],
            'path that only starts like the base path' => ['/apiary', 'https://example.com:8443/api/apiary'],
            'oauth path skips the base path' => ['/security/v1/oauth/token', 'https://example.com:8443/security/v1/oauth/token'],
        ];
    }
}
