<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Tests\Service;

use App\Entity\Tracker;
use App\Message\TrackEventMessage;
use App\Repository\TrackerRepository;
use App\Service\TrackerFacade;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Messenger\MessageBusInterface;

/**
 * Tests unitaires pour TrackerFacade
 * 
 * Couvre :
 * - getTrackers() avec pagination
 * - getTrackerById()
 * - clearAllTrackers()
 * - trackEvent()
 */
class TrackerFacadeTest extends TestCase
{
    private $trackerFacade;
    private $mockTrackerRepository;
    private $mockEntityManager;
    private $mockMessageBus;

    protected function setUp(): void
    {
        $this->mockTrackerRepository = $this->createMock(TrackerRepository::class);
        $this->mockEntityManager = $this->createMock(EntityManagerInterface::class);
        $this->mockMessageBus = $this->createMock(MessageBusInterface::class);

        $this->trackerFacade = new TrackerFacade(
            $this->mockMessageBus,
            $this->mockTrackerRepository,
            $this->mockEntityManager
        );
    }

    // ========================================================================
    // TESTS DE getTrackers()
    // ========================================================================

    /**
     * Test de la récupération des trackers avec pagination
     */
    public function testGetTrackers(): void
    {
        // Créer des trackers mocks
        $tracker1 = $this->createMock(Tracker::class);
        $tracker1->method('getId')->willReturn(1);
        $tracker1->method('getDateTime')->willReturn(new \DateTime('2024-01-01 10:00:00'));
        $tracker1->method('getPage')->willReturn('/page1');
        $tracker1->method('getButton')->willReturn('button1');
        $tracker1->method('getProduct')->willReturn(['id' => 1, 'name' => 'Product 1']);
        $tracker1->method('getMeasure')->willReturn('click');
        $tracker1->method('getValue')->willReturn(1.0);
        $tracker1->method('getUsername')->willReturn('user1');

        $tracker2 = $this->createMock(Tracker::class);
        $tracker2->method('getId')->willReturn(2);
        $tracker2->method('getDateTime')->willReturn(new \DateTime('2024-01-01 11:00:00'));
        $tracker2->method('getPage')->willReturn('/page2');
        $tracker2->method('getButton')->willReturn('button2');
        $tracker2->method('getProduct')->willReturn(['id' => 2, 'name' => 'Product 2']);
        $tracker2->method('getMeasure')->willReturn('open');
        $tracker2->method('getValue')->willReturn(2.0);
        $tracker2->method('getUsername')->willReturn('user2');

        $trackers = [$tracker1, $tracker2];

        $this->mockTrackerRepository
            ->method('findPaginated')
            ->with(0, 50)
            ->willReturn($trackers);

        $this->mockTrackerRepository
            ->method('countAll')
            ->willReturn(2);

        $result = $this->trackerFacade->getTrackers(0, 50);

        $this->assertArrayHasKey('data', $result);
        $this->assertArrayHasKey('pagination', $result);
        
        $this->assertCount(2, $result['data']);
        $this->assertEquals(1, $result['data'][0]['id']);
        $this->assertEquals('/page1', $result['data'][0]['page']);
        $this->assertEquals(2, $result['data'][1]['id']);
        $this->assertEquals('/page2', $result['data'][1]['page']);

        $this->assertEquals(0, $result['pagination']['page']);
        $this->assertEquals(50, $result['pagination']['limit']);
        $this->assertEquals(2, $result['pagination']['total']);
        $this->assertEquals(1, $result['pagination']['totalPages']);
    }

    /**
     * Test de la pagination avec plusieurs pages
     */
    public function testGetTrackersPagination(): void
    {
        $trackers = [];
        for ($i = 0; $i < 25; $i++) {
            $tracker = $this->createMock(Tracker::class);
            $tracker->method('getId')->willReturn($i + 1);
            $tracker->method('getDateTime')->willReturn(new \DateTime());
            $tracker->method('getPage')->willReturn('/page' . $i);
            $tracker->method('getButton')->willReturn('button' . $i);
            $tracker->method('getProduct')->willReturn(['id' => $i + 1]);
            $tracker->method('getMeasure')->willReturn('click');
            $tracker->method('getValue')->willReturn(1.0);
            $tracker->method('getUsername')->willReturn('user' . $i);
            $trackers[] = $tracker;
        }

        $this->mockTrackerRepository
            ->method('findPaginated')
            ->with(0, 10)
            ->willReturn(array_slice($trackers, 0, 10));

        $this->mockTrackerRepository
            ->method('countAll')
            ->willReturn(25);

        $result = $this->trackerFacade->getTrackers(0, 10);

        $this->assertCount(10, $result['data']);
        $this->assertEquals(0, $result['pagination']['page']);
        $this->assertEquals(10, $result['pagination']['limit']);
        $this->assertEquals(25, $result['pagination']['total']);
        $this->assertEquals(3, $result['pagination']['totalPages']);
    }

    /**
     * Test de getTrackers avec une page vide
     */
    public function testGetTrackersEmptyPage(): void
    {
        $this->mockTrackerRepository
            ->method('findPaginated')
            ->with(10, 50)
            ->willReturn([]);

        $this->mockTrackerRepository
            ->method('countAll')
            ->willReturn(0);

        $result = $this->trackerFacade->getTrackers(10, 50);

        $this->assertEmpty($result['data']);
        $this->assertEquals(0, $result['pagination']['total']);
        $this->assertEquals(0, $result['pagination']['totalPages']);
    }

    // ========================================================================
    // TESTS DE getTrackerById()
    // ========================================================================

    /**
     * Test de la récupération d'un tracker par ID
     */
    public function testGetTrackerByIdFound(): void
    {
        $tracker = $this->createMock(Tracker::class);
        $tracker->method('getId')->willReturn(123);
        $tracker->method('getDateTime')->willReturn(new \DateTime('2024-01-01 12:00:00'));
        $tracker->method('getPage')->willReturn('/test/page');
        $tracker->method('getButton')->willReturn('test_button');
        $tracker->method('getProduct')->willReturn(['id' => 456, 'name' => 'Test Product']);
        $tracker->method('getMeasure')->willReturn('click');
        $tracker->method('getValue')->willReturn(1.5);
        $tracker->method('getUsername')->willReturn('testuser');

        $this->mockTrackerRepository
            ->method('find')
            ->with(123)
            ->willReturn($tracker);

        $result = $this->trackerFacade->getTrackerById(123);

        $this->assertNotNull($result);
        $this->assertArrayHasKey('id', $result);
        $this->assertArrayHasKey('dateTime', $result);
        $this->assertArrayHasKey('page', $result);
        $this->assertArrayHasKey('button', $result);
        $this->assertArrayHasKey('product', $result);
        $this->assertArrayHasKey('measure', $result);
        $this->assertArrayHasKey('value', $result);
        $this->assertArrayHasKey('username', $result);

        $this->assertEquals(123, $result['id']);
        $this->assertEquals('/test/page', $result['page']);
        $this->assertEquals('click', $result['measure']);
    }

    /**
     * Test de la récupération d'un tracker inexistant
     */
    public function testGetTrackerByIdNotFound(): void
    {
        $this->mockTrackerRepository
            ->method('find')
            ->with(999)
            ->willReturn(null);

        $result = $this->trackerFacade->getTrackerById(999);

        $this->assertNull($result);
    }

    // ========================================================================
    // TESTS DE clearAllTrackers()
    // ========================================================================

    /**
     * Test de la suppression de tous les trackers
     */
    public function testClearAllTrackers(): void
    {
        $this->mockTrackerRepository
            ->method('countAll')
            ->willReturn(10);

        $this->mockTrackerRepository
            ->expects($this->once())
            ->method('deleteAll');

        $count = $this->trackerFacade->clearAllTrackers();

        $this->assertEquals(10, $count);
    }

    /**
     * Test de clearAllTrackers avec aucun tracker
     */
    public function testClearAllTrackersEmpty(): void
    {
        $this->mockTrackerRepository
            ->method('countAll')
            ->willReturn(0);

        $this->mockTrackerRepository
            ->expects($this->once())
            ->method('deleteAll');

        $count = $this->trackerFacade->clearAllTrackers();

        $this->assertEquals(0, $count);
    }

    // ========================================================================
    // TESTS DE trackEvent()
    // ========================================================================

    /**
     * Test de l'envoi d'un événement de tracking
     */
    public function testTrackEvent(): void
    {
        $data = [
            'page' => '/test/page',
            'button' => 'test_button',
            'measure' => 'click',
            'value' => 1,
            'product' => ['id' => 1],
            'username' => 'testuser',
        ];

        $this->mockMessageBus
            ->expects($this->once())
            ->method('dispatch')
            ->with($this->callback(function ($message) use ($data) {
                return $message instanceof TrackEventMessage &&
                       $message->getData() === $data;
            }))
            ->willReturn(new \Symfony\Component\Messenger\Envelope(new TrackEventMessage($data)));

        $this->trackerFacade->trackEvent($data);
    }

    /**
     * Test de trackEvent avec des données partielles
     */
    public function testTrackEventWithPartialData(): void
    {
        $data = [
            'page' => '/test/page',
        ];

        $this->mockMessageBus
            ->expects($this->once())
            ->method('dispatch')
            ->with($this->callback(function ($message) use ($data) {
                return $message instanceof TrackEventMessage &&
                       $message->getData() === $data;
            }))
            ->willReturn(new \Symfony\Component\Messenger\Envelope(new TrackEventMessage($data)));

        $this->trackerFacade->trackEvent($data);
    }
}
