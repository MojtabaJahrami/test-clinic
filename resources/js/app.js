import './bootstrap';

/*
 * پلاگین‌های اختیاری Alpine.
 * Livewire 4 خودش Alpine را به‌صورت خودکار بارگذاری می‌کند، پس به‌جای import مستقیم
 * Alpine و خطر تداخل با نسخه‌ی داخلی Livewire، پلاگین‌ها را از طریق رویداد
 * `alpine:init` ثبت می‌کنیم — این روش استاندارد Livewire 4 است.
 */
import collapse from '@alpinejs/collapse';
import intersect from '@alpinejs/intersect';

window.addEventListener('alpine:init', () => {
    window.Alpine.plugin(collapse);
    window.Alpine.plugin(intersect);
});
