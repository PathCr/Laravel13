<?php

namespace App\Listeners;

use App\Events\ReviewSubmitted;
use App\Notifications\NewReviewNotification;

class SendReviewNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ReviewSubmitted $event): void
    {
        $owner = $event->review->site->user;

        $owner->notify(new NewReviewNotification($event->review));
    }
}
