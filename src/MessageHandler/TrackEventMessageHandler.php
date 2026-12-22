<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\MessageHandler;

use App\Entity\Tracker;
use App\Message\TrackEventMessage;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class TrackEventMessageHandler
{
    public function __construct(
        private EntityManagerInterface $entityManager
    ) {
    }

    public function __invoke(TrackEventMessage $message): void
    {
        $data = $message->getData();

        $tracker = new Tracker();
        $tracker->setDateTime(new \DateTime($data['date-time'] ?? 'now'));
        $tracker->setPage($data['page'] ?? '');
        $tracker->setButton($data['bouton'] ?? null);
        $tracker->setProduct($data['product'] ?? []);
        $tracker->setMeasure($data['mesure'] ?? '');
        $tracker->setValue($data['value'] ?? 0);
        $tracker->setUsername($data['username'] ?? '');

        $this->entityManager->persist($tracker);
        $this->entityManager->flush();
    }
}
