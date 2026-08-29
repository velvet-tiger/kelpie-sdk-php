<?php

declare(strict_types=1);

namespace Kelpie\Sdk\Tests\Resources;

use GuzzleHttp\Psr7\Response;
use Kelpie\Sdk\Tests\TestClientFactory;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

final class ListsTest extends TestCase
{
    public function testListCrud(): void
    {
        $history = [];
        $client = TestClientFactory::make([
            TestClientFactory::jsonResponse([
                'data' => [TestClientFactory::listWire()],
                'next_cursor' => null,
            ]),
            TestClientFactory::jsonResponse(TestClientFactory::listWire()),
            TestClientFactory::jsonResponse(TestClientFactory::listWire()),
            TestClientFactory::jsonResponse(array_merge(
                TestClientFactory::listWire(),
                ['name' => 'Key contacts'],
            )),
            new Response(204),
        ], $history);

        $page = $client->lists()->listFiltered(q: 'VIP', targetType: 'person');
        self::assertSame('list_01TEST', $page->data[0]->id);
        self::assertSame('person', $page->data[0]->targetType);
        self::assertSame(1, $page->data[0]->memberCount);

        $got = $client->lists()->get('list_01TEST');
        self::assertSame('VIP contacts', $got->name);

        $created = $client->lists()->create([
            'name' => 'VIP contacts',
            'target_type' => 'person',
        ]);
        self::assertSame('list_01TEST', $created->id);

        $updated = $client->lists()->update('list_01TEST', ['name' => 'Key contacts']);
        self::assertSame('Key contacts', $updated->name);

        $client->lists()->delete('list_01TEST');

        /** @var RequestInterface $listReq */
        $listReq = $history[0]['request'];
        parse_str($listReq->getUri()->getQuery(), $query);
        self::assertSame('VIP', $query['q']);
        self::assertSame('person', $query['target_type']);

        $createBody = json_decode((string) $history[2]['request']->getBody(), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame('person', $createBody['target_type']);
    }

    public function testMembersAndMemberships(): void
    {
        $history = [];
        $client = TestClientFactory::make([
            TestClientFactory::jsonResponse([
                'data' => [TestClientFactory::listMemberWire()],
                'next_cursor' => null,
            ]),
            TestClientFactory::jsonResponse(TestClientFactory::listMemberWire()),
            new Response(204),
            TestClientFactory::jsonResponse([
                'data' => [TestClientFactory::listMembershipWire()],
                'next_cursor' => null,
            ]),
        ], $history);

        $members = $client->lists()->members('list_01TEST');
        self::assertSame('lmem_01TEST', $members->data[0]->id);
        self::assertSame('Alex Rivera', $members->data[0]->targetName);

        $added = $client->lists()->addMember('list_01TEST', [
            'target_type' => 'person',
            'target_id' => 'per_01TEST',
        ]);
        self::assertSame('per_01TEST', $added->targetId);

        $client->lists()->removeMember('list_01TEST', 'lmem_01TEST');

        $memberships = $client->lists()->membershipsFor('person', 'per_01TEST');
        self::assertCount(1, $memberships);
        self::assertSame('VIP contacts', $memberships[0]->listName);
        self::assertSame('list_01TEST', $memberships[0]->listId);

        self::assertSame('/v1/lists/list_01TEST/members', $history[0]['request']->getUri()->getPath());
        self::assertSame('POST', $history[1]['request']->getMethod());
        self::assertSame('DELETE', $history[2]['request']->getMethod());
        self::assertSame('/v1/list-memberships', $history[3]['request']->getUri()->getPath());
        parse_str($history[3]['request']->getUri()->getQuery(), $query);
        self::assertSame('person', $query['target_type']);
        self::assertSame('per_01TEST', $query['target_id']);
    }
}
