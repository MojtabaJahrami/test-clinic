<?php

declare(strict_types=1);

return [

    'model' => [
        'singular' => 'رویداد',
        'plural' => 'رویدادها',
    ],

    'sections' => [
        'changes' => 'تغییرات',
    ],

    'fields' => [
        'event' => 'رویداد',
        'created_at' => 'زمان',
        'subject' => 'رکورد',
        'subject_type' => 'نوع رکورد',
        'causer' => 'کاربر',
        'log_name' => 'لاگ',
        'description' => 'توضیحات',
        'date_from' => 'از',
        'date_until' => 'تا',
    ],

    'events' => [
        'created' => 'ایجاد شد',
        'updated' => 'به‌روزرسانی شد',
        'deleted' => 'حذف شد',
        'restored' => 'بازیابی شد',
    ],

    'boolean' => [
        'true' => 'بله',
        'false' => 'خیر',
    ],

    'causer' => [
        'system' => 'سیستم',
    ],

    'indicators' => [
        'from' => 'از',
        'until' => 'تا',
    ],

    'empty' => [
        'heading' => 'فعالیتی ثبت نشده است',
        'description' => 'به‌محض اینکه رکوردی ایجاد یا تغییر کند، در اینجا نمایش داده می‌شود.',
        'timeline' => 'هنوز فعالیتی برای این رکورد ثبت نشده است.',
    ],

    'no_changes' => 'هیچ تغییر فیلدی ثبت نشده است.',

    'action' => [
        'label' => 'سوابق',
        'heading' => 'سوابق نوبت',
        'close' => 'بستن',
    ],

    'timeline' => [
        'truncated' => ':shown از :total مورد',
        'show_all' => 'نمایش همه',
    ],

    'actions' => [
        'open_subject' => 'مشاهده رکورد',
    ],

    'restore' => [
        'label' => 'بازیابی',
        'heading' => 'بازیابی نسخه',
        'description' => 'رکورد به مقادیر قبلی ذخیره‌شده در این ورودی بازگردانده می‌شود. این کار یک ورودی لاگ جدید ایجاد می‌کند.',
        'submit' => 'بازیابی',
        'failed_title' => 'امکان بازیابی وجود ندارد',
        'failed_body' => 'رکورد مرتبط دیگر در دسترس نیست.',
        'unchanged_title' => 'چیزی برای بازیابی نیست',
        'unchanged_body' => 'رکورد هم‌اکنون مقادیر قبلی را دارد.',
        'restored_title' => 'رکورد بازیابی شد',
        'restored_body' => 'مقادیر قبلی اعمال شد.',
    ],

    'formats' => [
        'datetime_full' => 'd.m.Y H:i:s',
    ],

];
