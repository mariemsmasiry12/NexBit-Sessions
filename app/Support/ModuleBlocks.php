<?php

namespace App\Support;

use InvalidArgumentException;

/**
 * صيغة محتوى الموديول: قايمة بلوكات JSON. كل بلوك له type وحقول معروفة.
 * بنتحقق منها وقت الكتابة (Seeder / الاستيراد / لوحة الأدمن)، والعرض بيتجاهل أي نوع غير معروف.
 *
 *  heading  {text, level?(2|3)}
 *  text     {body}                  (Markdown آمن، من غير HTML)
 *  list     {items[], ordered?}
 *  code     {code, language?}
 *  image    {src, alt, caption?}
 *  video    {src, title?, provider:'file'}
 *  callout  {variant: note|tip|warning, body}
 *  summary  {body, title?}
 */
class ModuleBlocks
{
    public const TYPES = ['heading', 'text', 'list', 'code', 'image', 'video', 'callout', 'summary'];

    public static function validate(array $blocks): void
    {
        foreach (array_values($blocks) as $i => $block) {
            $n = $i + 1;

            if (! is_array($block) || ! isset($block['type']) || ! in_array($block['type'], self::TYPES, true)) {
                throw new InvalidArgumentException("البلوك رقم $n: النوع غير معروف.");
            }

            match ($block['type']) {
                'heading' => self::requireString($block, 'text', $n),
                'text' => self::requireString($block, 'body', $n),
                'code' => self::requireString($block, 'code', $n),
                'summary' => self::requireString($block, 'body', $n),
                'list' => self::validateList($block, $n),
                'image' => self::validateMedia($block, $n, requireAlt: true),
                'video' => self::validateVideo($block, $n),
                'callout' => self::validateCallout($block, $n),
            };
        }
    }

    public static function isSafeUrl(string $url): bool
    {
        return (bool) preg_match('#^(https?://|/(?!/))[^\s]+$#i', $url);
    }

    private static function requireString(array $block, string $key, int $n): void
    {
        if (! isset($block[$key]) || ! is_string($block[$key]) || trim($block[$key]) === '') {
            throw new InvalidArgumentException("البلوك رقم $n ({$block['type']}): الحقل $key مطلوب.");
        }
    }

    private static function validateList(array $block, int $n): void
    {
        if (empty($block['items']) || ! is_array($block['items']) || array_filter($block['items'], fn ($i) => ! is_string($i) || trim($i) === '')) {
            throw new InvalidArgumentException("البلوك رقم $n (list): items لازم تكون قايمة نصوص.");
        }
    }

    private static function validateMedia(array $block, int $n, bool $requireAlt): void
    {
        if (! isset($block['src']) || ! is_string($block['src']) || ! self::isSafeUrl($block['src'])) {
            throw new InvalidArgumentException("البلوك رقم $n ({$block['type']}): الرابط src غير صالح.");
        }

        if ($requireAlt) {
            self::requireString($block, 'alt', $n);
        }
    }

    private static function validateVideo(array $block, int $n): void
    {
        self::validateMedia($block, $n, requireAlt: false);

        if (($block['provider'] ?? null) !== 'file') {
            throw new InvalidArgumentException("البلوك رقم $n (video): provider لازم يكون file حالياً.");
        }
    }

    private static function validateCallout(array $block, int $n): void
    {
        self::requireString($block, 'body', $n);

        if (! in_array($block['variant'] ?? null, ['note', 'tip', 'warning'], true)) {
            throw new InvalidArgumentException("البلوك رقم $n (callout): variant لازم يكون note أو tip أو warning.");
        }
    }
}
