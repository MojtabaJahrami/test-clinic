<?php

namespace App\Observers;

use App\Models\WaitingList;

class WaitingListObserver
{
    public function created(WaitingList $waitingList): void
    {
        // نمونه: می‌توان بلافاصله بررسی کرد آیا ظرفیت خالی موجود است
    }
}
