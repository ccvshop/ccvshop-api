<?php

declare(strict_types=1);

namespace CCVShop\ApiTests\Endpoints;

use CCVShop\Api\ApiClient;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

/**
 * The accept-language header is optional. Guzzle 8 rejects a null header value,
 * so the SDK must leave the header out when no language is set.
 *
 * @group offline
 */
class AcceptLanguageHeaderTest extends TestCase
{
    private const PUBLIC = 'test-public';
    private const SECRET = 'test-secret';
    private const DATE   = '2026-01-01T00:00:00+00:00';
    private const URI    = '/api/rest/v1/brands/7';

    /** @var array<int,array<string,mixed>> */
    private array $history = [];

    public function testHeaderIsLeftOutWhenNoLanguageIsSet(): void
    {
        $client = $this->makeClient();

        $client->brands->get(7);

        $this->assertFalse($this->history[0]['request']->hasHeader('accept-language'));
    }

    public function testHeaderIsSentWhenLanguageIsSet(): void
    {
        $client = $this->makeClient();
        $client->brands->setAcceptLanguage('nl');

        $client->brands->get(7);

        $this->assertSame(['nl'], $this->history[0]['request']->getHeader('accept-language'));
    }

    private function makeClient(): ApiClient
    {
        $body = (string) json_encode(['id' => 7]);
        $hash = hash_hmac('sha512', implode('|', [self::PUBLIC, 'GET', self::URI, $body, self::DATE]), self::SECRET);

        $this->history = [];
        $stack = HandlerStack::create(new MockHandler([
            new Response(200, ['x-hash' => $hash, 'x-date' => self::DATE], $body),
        ]));
        $stack->push(Middleware::history($this->history));

        return new ApiClient('https://shop.example.test', self::PUBLIC, self::SECRET, new Client(['handler' => $stack]));
    }
}
