<?php

declare(strict_types=1);

namespace Inboxroad\Test\Api;

use Inboxroad\Api\Resources;
use Inboxroad\HttpClient\HttpClientInterface;
use Inboxroad\HttpClient\HttpResponse;
use PHPUnit\Framework\TestCase;

final class ResourcesTest extends TestCase
{
    public function testFeedbackQuery(): void
    {
        $client = $this->createMock(HttpClientInterface::class);
        $response = new HttpResponse('{"results":[]}', 200);
        $client->expects(self::once())->method('get')->with('bounces?page=2&include_soft=1')->willReturn($response);

        self::assertSame($response, (new Resources($client))->bounces(['page' => 2, 'include_soft' => 1]));
    }

    public function testContactCreationUsesVersionTwoAndEncodesThePath(): void
    {
        $client = $this->createMock(HttpClientInterface::class);
        $response = new HttpResponse('{}', 201);
        $payload = ['email' => 'alex@example.com', 'plan' => 'pro'];
        $client->expects(self::once())->method('post')
            ->with('/api/v2/contacts-lists/list%2Fone/contacts/', ['json' => $payload])
            ->willReturn($response);

        self::assertSame($response, (new Resources($client))->createContact('list/one', $payload));
    }

    public function testTemplateCategoriesUseRepeatedParameters(): void
    {
        $client = $this->createMock(HttpClientInterface::class);
        $response = new HttpResponse('[]', 200);
        $client->expects(self::once())->method('get')
            ->with('/api/v2/email-templates/?categories=newsletters&categories=transactional')
            ->willReturn($response);

        self::assertSame($response, (new Resources($client))->emailTemplates([
            'categories' => ['newsletters', 'transactional'],
        ]));
    }
}
