بعد فك الباقة امسحي الـ Models القديمة:
Remove-Item app\Models\Lesson.php, app\Models\LessonProgress.php, app\Models\Notification.php
ثم: composer dump-autoload ; php artisan test
