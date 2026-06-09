<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\Document\UserRecord;
use App\Repository\PaginatedResult;
use App\Repository\UserRecordRepositoryInterface;
use DateTimeImmutable;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class UserRecordApiTest extends WebTestCase
{
    public function testPostReturnsAcceptedAndDispatchesMessage(): void
    {
        $client = self::createClient();
        $client->request('POST', '/api/user-records', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode([
            'firstName' => 'John',
            'lastName' => 'Doe',
            'phoneNumbers' => ['+380971234567'],
        ], JSON_THROW_ON_ERROR));

        self::assertResponseStatusCodeSame(202);

        $transport = self::getContainer()->get('messenger.transport.async');
        self::assertCount(1, $transport->get());
    }

    public function testValidationErrorsReturnBadRequest(): void
    {
        $client = self::createClient();
        $client->request('POST', '/api/user-records', [], [], ['CONTENT_TYPE' => 'application/json'], json_encode([
            'firstName' => '',
            'lastName' => 'Doe',
            'phoneNumbers' => [],
        ], JSON_THROW_ON_ERROR));

        self::assertResponseStatusCodeSame(400);
        self::assertJson($client->getResponse()->getContent());

        $data = json_decode($client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame('Validation failed', $data['message']);
    }

    public function testGetReturnsPaginatedRecords(): void
    {
        $client = self::createClient();
        self::getContainer()->set(UserRecordRepositoryInterface::class, new InMemoryUserRecordRepository());

        $client->request('GET', '/api/user-records?page=1&limit=20&sort=createdAt&direction=desc');

        self::assertResponseIsSuccessful();
        $data = json_decode($client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);

        self::assertCount(1, $data['items']);
        self::assertSame(1, $data['pagination']['page']);
        self::assertSame(20, $data['pagination']['limit']);
        self::assertSame(1, $data['pagination']['total']);
    }

    public function testSortingWorksThroughRepositoryParameters(): void
    {
        $repository = new InMemoryUserRecordRepository();
        $client = self::createClient();
        self::getContainer()->set(UserRecordRepositoryInterface::class, $repository);

        $client->request('GET', '/api/user-records?page=1&limit=20&sort=lastName&direction=asc');

        self::assertResponseIsSuccessful();
        self::assertSame(['lastName', 'asc'], $repository->lastSort);
    }

    public function testPaginationWorksThroughRepositoryParameters(): void
    {
        $repository = new InMemoryUserRecordRepository();
        $client = self::createClient();
        self::getContainer()->set(UserRecordRepositoryInterface::class, $repository);

        $client->request('GET', '/api/user-records?page=3&limit=5');

        self::assertResponseIsSuccessful();
        self::assertSame([3, 5], $repository->lastPagination);
    }
}

final class InMemoryUserRecordRepository implements UserRecordRepositoryInterface
{
    /**
     * @var array{string, string}|null
     */
    public ?array $lastSort = null;

    /**
     * @var array{int, int}|null
     */
    public ?array $lastPagination = null;

    public function save(UserRecord $record): void
    {
    }

    public function findPaginated(int $page, int $limit, string $sort, string $direction): PaginatedResult
    {
        $this->lastSort = [$sort, $direction];
        $this->lastPagination = [$page, $limit];

        return new PaginatedResult([
            new UserRecord(
                '018f8b7c-8f1f-7000-9000-000000000001',
                'John',
                'Doe',
                ['+380971234567'],
                '8.8.8.8',
                'US',
                'United States',
                new DateTimeImmutable('2026-01-01T12:00:00+00:00'),
                new DateTimeImmutable('2026-01-01T12:00:00+00:00'),
            ),
        ], $page, $limit, 1);
    }
}
