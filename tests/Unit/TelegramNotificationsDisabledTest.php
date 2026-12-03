<?php

namespace Tests\Unit;

use App\Notifications\SendNewUserNotification;
use App\Notifications\SendTransactionNotification;
use PHPUnit\Framework\TestCase;

class TelegramNotificationsDisabledTest extends TestCase
{
    public function test_new_user_notification_has_no_delivery_channels()
    {
        $notification = new SendNewUserNotification(null);

        $this->assertSame([], $notification->via(null));
    }

    public function test_transaction_notification_has_no_delivery_channels()
    {
        $notification = new SendTransactionNotification(null);

        $this->assertSame([], $notification->via(null));
    }
}
