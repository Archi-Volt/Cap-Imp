<?php
// SPDX-License-Identifier: AGPL-3.0-or-later

namespace App\Message;

/**
 * Message for tracking user events asynchronously via Messenger.
 */
class TrackEventMessage
{
    public function __construct(
        private array $data
    ) {
    }

    public function getData(): array
    {
        return $this->data;
    }
}
