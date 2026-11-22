<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\Module;
use App\Models\ModuleAttachment;
use App\Models\Track;
use App\Models\User;
use App\Models\WorkshopSession;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/** كورس Foundations وهيكل السيشنات. المحتوى تجريبي وبيتبدّل بالمحتوى الحقيقي لما يوصل. */
class CourseSeeder extends Seeder
{
    public function run(): void
    {
        // الكورس لازم له مدرّس (instructor_id إلزامي). نفضّل مدرّس، وبعده أدمن.
        $instructorId = User::where('role', 'teacher')->value('id')
            ?? User::whereIn('role', ['admin', 'super_admin'])->value('id');

        if (! $instructorId) {
            $this->command?->warn('CourseSeeder: مفيش مدرّس ولا أدمن، هيتخطّى الكورس. أنشئي حساب أدمن وشغّلي db:seed تاني.');

            return;
        }

        $category = Category::updateOrCreate(
            ['slug' => 'software-engineering'],
            ['name' => 'هندسة البرمجيات', 'description' => 'أساسيات وتطبيقات هندسة البرمجيات.', 'is_active' => true],
        );

        $course = Course::updateOrCreate(['slug' => 'foundations'], [
            'category_id' => $category->id,
            'track_id' => Track::where('slug', 'foundations')->value('id'),
            'instructor_id' => $instructorId,
            'title' => 'Foundations',
            'description' => 'المستوى الأول: ابدأ من أول خطوة.',
            'price' => 0,
            'level' => 'beginner',
            'status' => 'published',
        ]);

        $session = WorkshopSession::updateOrCreate(['course_id' => $course->id, 'number' => 1], [
            'title' => 'إيه اللي بيحصل لما تدوس؟',
            'slug' => 'session-01',
            'summary' => 'رحلة الضغطة من المتصفح لحد ما الصفحة تظهر.',
            'status' => 'published',
            'estimated_minutes' => 60,
            'published_at' => now(),
        ]);

        foreach (['قريباً 02' => 2, 'قريباً 03' => 3] as $title => $number) {
            WorkshopSession::updateOrCreate(['course_id' => $course->id, 'number' => $number], [
                'title' => $title,
                'slug' => 'session-0'.$number,
                'status' => 'coming_soon',
            ]);
        }

        $modules = [
            ['مقدمة', 'core', 5, $this->intro()],
            ['الشرح الأساسي', 'core', 20, $this->explanation()],
            ['تطبيق عملي', 'core', 20, $this->practice()],
            ['اختبار قصير', 'core', 10, $this->quizPlaceholder()],
            ['تعمّق إضافي', 'extended', 15, $this->deepDive()],
        ];

        $created = [];

        foreach ($modules as $i => [$title, $kind, $minutes, $blocks]) {
            $module = Module::updateOrCreate(
                ['workshop_session_id' => $session->id, 'position' => $i + 1],
                ['title' => $title, 'kind' => $kind, 'minutes' => $minutes],
            );
            $module->setBlocks($blocks)->save();
            $created[$i] = $module;
        }

        $this->seedHandout($created[1]);
    }

    private function intro(): array
    {
        return [
            ['type' => 'heading', 'text' => 'هنتعلم إيه؟'],
            ['type' => 'text', 'body' => 'في السيشن دي هنتابع **رحلة الضغطة** من أول ما تدوسي على رابط لحد ما الصفحة تظهر قدامك. (محتوى تجريبي)'],
            ['type' => 'list', 'items' => ['إزاي المتصفح بيعرف العنوان', 'إيه اللي بيحصل في الشبكة', 'إزاي الصفحة بتتعرض']],
            ['type' => 'callout', 'variant' => 'tip', 'body' => 'خدي ملاحظات وانتي بتقري، تقدري تحفظيها من تحت الصفحة.'],
        ];
    }

    private function explanation(): array
    {
        return [
            ['type' => 'heading', 'text' => 'الطلب والرد'],
            ['type' => 'text', 'body' => "المتصفح بيبعت **طلب (Request)** والسيرفر بيرد بـ **رد (Response)**.\n\nالطلب بيبقى شبه كده:"],
            ['type' => 'code', 'language' => 'http', 'code' => "GET /index.html HTTP/1.1\nHost: example.com"],
            ['type' => 'video', 'provider' => 'file', 'src' => 'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4', 'title' => 'فيديو تجريبي لاختبار المشغّل (مش جزء من المحتوى)'],
            ['type' => 'callout', 'variant' => 'warning', 'body' => 'ما تدخليش بياناتك على أي موقع من غير ما تتأكدي إنه بيبدأ بـ `https`.'],
            ['type' => 'summary', 'body' => "- الطلب بيروح للسيرفر\n- السيرفر بيرد\n- المتصفح بيعرض الرد"],
        ];
    }

    private function practice(): array
    {
        return [
            ['type' => 'heading', 'text' => 'جرّبي بنفسك'],
            ['type' => 'list', 'ordered' => true, 'items' => ['افتحي أدوات المطوّر في المتصفح (F12)', 'روحي لتبويب Network', 'حدّثي الصفحة وشوفي الطلبات']],
            ['type' => 'code', 'language' => 'js', 'code' => "fetch('/up').then(r => console.log(r.status))"],
        ];
    }

    private function quizPlaceholder(): array
    {
        return [
            ['type' => 'callout', 'variant' => 'note', 'body' => 'الاختبار القصير بيتضاف في المرحلة 2C. دلوقتي اضغطي "خلّصت الموديول".'],
        ];
    }

    private function deepDive(): array
    {
        return [
            ['type' => 'heading', 'text' => 'للي عايز يتعمّق'],
            ['type' => 'text', 'body' => 'موديول إضافي اختياري، مش بيدخل في نسبة التقدّم. (محتوى تجريبي)'],
        ];
    }

    /** ملف PDF تجريبي صغير عشان نجرّب التحميل */
    private function seedHandout(Module $module): void
    {
        $path = 'module-attachments/session-01-handout.pdf';
        $pdf = $this->demoPdf();

        Storage::disk('local')->put($path, $pdf);

        ModuleAttachment::updateOrCreate(['module_id' => $module->id, 'path' => $path], [
            'title' => 'ورقة السيشن 01 (تجريبي)',
            'kind' => 'pdf',
            'disk' => 'local',
            'size' => strlen($pdf),
            'position' => 1,
        ]);
    }

    private function demoPdf(): string
    {
        $stream = 'BT /F1 18 Tf 72 760 Td (NexBit - demo handout, Session 01) Tj ET';
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
            '<< /Length '.strlen($stream)." >>\nstream\n".$stream."\nendstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $i => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($i + 1)." 0 obj\n".$object."\nendobj\n";
        }

        $xref = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";

        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf."trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n".$xref."\n%%EOF";
    }
}
