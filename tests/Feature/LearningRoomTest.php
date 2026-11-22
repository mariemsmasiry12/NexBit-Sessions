<?php

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LearningEvent;
use App\Models\Module;
use App\Models\ModuleAttachment;
use App\Models\ModuleNote;
use App\Models\ModuleProgress;
use App\Models\User;
use App\Models\WorkshopSession;
use App\Support\CurrentInstitution;
use App\Support\ModuleBlocks;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    CurrentInstitution::ensure();

    $this->student = User::factory()->create(['role' => 'student']);
    $this->teacher = User::factory()->create(['role' => 'teacher']);
    $this->course = Course::factory()->published()->create(['instructor_id' => $this->teacher->id]);
    $this->session = WorkshopSession::factory()->published()->for($this->course)->create(['number' => 1, 'title' => 'Session One']);

    $this->m1 = Module::factory()->for($this->session, 'session')->create(['position' => 1, 'title' => 'Intro', 'kind' => 'core']);
    $this->m2 = Module::factory()->for($this->session, 'session')->create(['position' => 2, 'title' => 'Deep', 'kind' => 'core']);
    $this->bonus = Module::factory()->extended()->for($this->session, 'session')->create(['position' => 3, 'title' => 'Bonus']);

    Enrollment::factory()->create(['student_id' => $this->student->id, 'course_id' => $this->course->id]);
});

// ---------- صيغة البلوكات ----------

it('accepts every valid block type', function () {
    ModuleBlocks::validate([
        ['type' => 'heading', 'text' => 'H'],
        ['type' => 'text', 'body' => 'B'],
        ['type' => 'list', 'items' => ['a', 'b'], 'ordered' => true],
        ['type' => 'code', 'code' => 'x = 1', 'language' => 'py'],
        ['type' => 'image', 'src' => 'https://example.com/a.png', 'alt' => 'A'],
        ['type' => 'video', 'src' => '/storage/v.mp4', 'provider' => 'file'],
        ['type' => 'callout', 'variant' => 'tip', 'body' => 'T'],
        ['type' => 'summary', 'body' => 'S'],
    ]);

    expect(true)->toBeTrue();
});

it('rejects unknown types, unsafe urls and bad fields', function (array $block) {
    expect(fn () => ModuleBlocks::validate([$block]))->toThrow(InvalidArgumentException::class);
})->with([
    'unknown type' => [['type' => 'script', 'body' => 'x']],
    'missing text' => [['type' => 'heading']],
    'javascript url' => [['type' => 'image', 'src' => 'javascript:alert(1)', 'alt' => 'x']],
    'protocol relative url' => [['type' => 'image', 'src' => '//evil.com/a.png', 'alt' => 'x']],
    'image without alt' => [['type' => 'image', 'src' => 'https://example.com/a.png']],
    'youtube provider' => [['type' => 'video', 'src' => 'https://example.com/v', 'provider' => 'youtube']],
    'bad callout variant' => [['type' => 'callout', 'variant' => 'danger', 'body' => 'x']],
    'empty list' => [['type' => 'list', 'items' => []]],
]);

it('refuses to save invalid blocks on a module', function () {
    expect(fn () => $this->m1->setBlocks([['type' => 'nope']]))->toThrow(InvalidArgumentException::class);
});

// ---------- العرض ----------

it('renders blocks and escapes code', function () {
    $this->m1->setBlocks([
        ['type' => 'heading', 'text' => 'My Heading'],
        ['type' => 'text', 'body' => 'Hello **world**'],
        ['type' => 'code', 'code' => '<b>x</b>'],
        ['type' => 'callout', 'variant' => 'warning', 'body' => 'Careful'],
        ['type' => 'summary', 'body' => 'In short'],
    ])->save();

    $this->actingAs($this->student)->get(route('learn.show', $this->m1))
        ->assertOk()
        ->assertSee('My Heading')
        ->assertSee('<strong>world</strong>', false)
        ->assertSee('<b>x</b>')               // ظاهر كنص (متهرّب)
        ->assertDontSee('<b>x</b>', false)    // مش HTML خام
        ->assertSee('Careful')
        ->assertSee('In short');
});

it('strips scripts from text blocks', function () {
    $this->m1->setBlocks([['type' => 'text', 'body' => "<script>alert(1)</script>\n\nhello there"]])->save();

    $this->actingAs($this->student)->get(route('learn.show', $this->m1))
        ->assertOk()
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertSee('hello there');
});

it('shows the module list with both groups and navigation', function () {
    $this->actingAs($this->student)->get(route('learn.show', $this->m1))
        ->assertSee('Intro')->assertSee('Deep')->assertSee('Bonus')
        ->assertSee('الأساسي')->assertSee('الإضافي')
        ->assertSee(route('learn.show', $this->m2), false);
});

// ---------- الصلاحيات ----------

it('lets the right people in and keeps the rest out', function () {
    $stranger = User::factory()->create(['role' => 'student']);
    $otherTeacher = User::factory()->create(['role' => 'teacher']);
    $admin = User::factory()->create(['role' => 'admin']);
    $advisor = User::factory()->create(['role' => 'advisor']);
    $url = route('learn.show', $this->m1);

    $this->actingAs($this->student)->get($url)->assertOk();
    $this->actingAs($this->teacher)->get($url)->assertOk();
    $this->actingAs($admin)->get($url)->assertOk();
    $this->actingAs($advisor)->get($url)->assertOk();
    $this->actingAs($stranger)->get($url)->assertForbidden();
    $this->actingAs($otherTeacher)->get($url)->assertForbidden();
});

it('hides modules of unpublished sessions from students', function () {
    $this->session->forceFill(['status' => 'coming_soon'])->save();

    $this->actingAs($this->student)->get(route('learn.show', $this->m1))->assertForbidden();
    $this->actingAs($this->teacher)->get(route('learn.show', $this->m1))->assertOk();
});

it('sends guests to login', function () {
    $this->get(route('learn.show', $this->m1))->assertRedirect('/login');
});

// ---------- التقدّم ----------

it('starts progress and logs the first open only once', function () {
    $this->actingAs($this->student)->get(route('learn.show', $this->m1));
    $this->actingAs($this->student)->get(route('learn.show', $this->m1));

    $progress = ModuleProgress::where('user_id', $this->student->id)->where('module_id', $this->m1->id)->first();

    expect($progress->status)->toBe('in_progress')
        ->and(LearningEvent::where('event_type', 'module.opened')->count())->toBe(1);
});

it('saves position and percentage, never lowers the percentage, and logs only key events', function () {
    $url = route('learn.progress', $this->m1);

    $this->actingAs($this->student)
        ->postJson($url, ['position' => 125, 'percentage' => 40, 'event' => 'progress'])->assertOk();
    $this->postJson($url, ['position' => 30, 'percentage' => 10, 'event' => 'seek'])->assertOk();

    $progress = ModuleProgress::where('user_id', $this->student->id)->where('module_id', $this->m1->id)->first();

    expect($progress->progress_percentage)->toBe(40)
        ->and($progress->last_position)->toBe(30)
        ->and($progress->status)->toBe('in_progress')
        ->and(LearningEvent::where('event_type', 'video.seek')->count())->toBe(1)
        ->and(LearningEvent::where('event_type', 'video.progress')->count())->toBe(0);
});

it('rejects invalid progress payloads', function () {
    $this->actingAs($this->student)->postJson(route('learn.progress', $this->m1), ['position' => -1, 'percentage' => 500, 'event' => 'hack'])
        ->assertStatus(422);
});

it('keeps progress updates for students only', function () {
    $this->actingAs($this->teacher)
        ->postJson(route('learn.progress', $this->m1), ['position' => 1, 'percentage' => 1, 'event' => 'progress'])
        ->assertForbidden();

    $stranger = User::factory()->create(['role' => 'student']);
    $this->actingAs($stranger)
        ->postJson(route('learn.progress', $this->m1), ['position' => 1, 'percentage' => 1, 'event' => 'progress'])
        ->assertForbidden();
});

it('completes the module when the video ends', function () {
    $this->actingAs($this->student)
        ->postJson(route('learn.progress', $this->m1), ['position' => 100, 'percentage' => 100, 'event' => 'ended'])
        ->assertOk();

    $progress = ModuleProgress::where('user_id', $this->student->id)->where('module_id', $this->m1->id)->first();

    expect($progress->status)->toBe('completed')
        ->and(LearningEvent::where('event_type', 'module.completed')->count())->toBe(1);
});

it('completes modules by button, moves on, and finishes the enrollment after the last core module', function () {
    $this->actingAs($this->student)
        ->post(route('learn.complete', $this->m1))
        ->assertRedirect(route('learn.show', $this->m2));

    expect(Enrollment::where('student_id', $this->student->id)->first()->status)->toBe('active');

    $this->post(route('learn.complete', $this->m2))->assertRedirect(route('learn.show', $this->bonus));

    $enrollment = Enrollment::where('student_id', $this->student->id)->first();

    expect($enrollment->status)->toBe('completed')
        ->and($enrollment->completed_at)->not->toBeNull()
        ->and(LearningEvent::where('event_type', 'course.completed')->count())->toBe(1);

    // الإنهاء مرتين ما بيكرّرش الأحداث
    $this->post(route('learn.complete', $this->m2));
    expect(LearningEvent::where('event_type', 'module.completed')->count())->toBe(2);
});

// ---------- الملاحظات ----------

it('keeps one private note per student per module', function () {
    $other = User::factory()->create(['role' => 'student']);
    Enrollment::factory()->create(['student_id' => $other->id, 'course_id' => $this->course->id]);

    $this->actingAs($this->student)->put(route('learn.note', $this->m1), ['body' => 'first note'])->assertRedirect();
    $this->put(route('learn.note', $this->m1), ['body' => 'second note'])->assertRedirect();

    expect(ModuleNote::where('user_id', $this->student->id)->count())->toBe(1)
        ->and(ModuleNote::first()->body)->toBe('second note');

    $this->get(route('learn.show', $this->m1))->assertSee('second note');

    $this->actingAs($other)->get(route('learn.show', $this->m1))->assertDontSee('second note');
});

it('requires a note body', function () {
    $this->actingAs($this->student)->put(route('learn.note', $this->m1), ['body' => ''])->assertSessionHasErrors('body');
});

// ---------- المرفقات ----------

it('lets enrolled students download attachments and blocks everyone else', function () {
    Storage::fake('local');
    Storage::disk('local')->put('module-attachments/h.pdf', '%PDF-demo');

    $attachment = (new ModuleAttachment)->forceFill([
        'module_id' => $this->m1->id, 'title' => 'Handout', 'kind' => 'pdf',
        'disk' => 'local', 'path' => 'module-attachments/h.pdf', 'size' => 9, 'position' => 1,
    ]);
    $attachment->save();

    $stranger = User::factory()->create(['role' => 'student']);

    $this->actingAs($this->student)->get(route('learn.show', $this->m1))->assertSee('Handout');
    $this->actingAs($this->student)->get(route('learn.attachments.download', $attachment))->assertOk();
    $this->actingAs($stranger)->get(route('learn.attachments.download', $attachment))->assertForbidden();
});

// ---------- الداشبورد ----------

it('links the dashboard "continue" card to the learning room', function () {
    ModuleProgress::factory()->create([
        'user_id' => $this->student->id, 'module_id' => $this->m2->id,
        'status' => 'in_progress', 'progress_percentage' => 40, 'last_position' => 125, 'last_seen_at' => now(),
    ]);

    $this->actingAs($this->student)->get('/student')
        ->assertOk()
        ->assertSee(route('learn.show', $this->m2), false);
});
