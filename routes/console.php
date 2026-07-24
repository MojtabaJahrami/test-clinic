<?php

use Illuminate\Support\Facades\Schedule;

// ارسال روزانه‌ی یادآوری ۲۴ ساعته نوبت‌های فردا
Schedule::command('appointments:remind')->dailyAt('10:00');
