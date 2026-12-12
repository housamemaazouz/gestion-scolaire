<?php

namespace App\Support;

/**
 * معطيات عربية جاهزة للملء التجريبي (أسماء تلاميذ وأولياء وأساتذة).
 * الأسماء خيالية ولا تشير إلى أشخاص أو مؤسسات حقيقية.
 */
class DemoData
{
    public const MALE_NAMES = [
        'ياسين', 'أيوب', 'محمد', 'عبد الرحمان', 'إلياس', 'أنس', 'حمزة', 'مهدي',
        'زكرياء', 'يوسف', 'عثمان', 'رضى', 'بدر', 'سعد', 'خالد', 'عماد',
        'أمين', 'نبيل', 'طارق', 'إسماعيل',
    ];

    public const FEMALE_NAMES = [
        'سارة', 'مريم', 'هاجر', 'أسماء', 'زينب', 'سلمى', 'إيمان', 'خديجة',
        'نجاة', 'هدى', 'أميمة', 'ريم', 'لينا', 'ياسمين', 'فاطمة الزهراء', 'نورهان',
        'شيماء', 'حنان', 'سناء', 'غزلان',
    ];

    public const FAMILY_NAMES = [
        'العلوي', 'بناني', 'الإدريسي', 'التازي', 'بوزيان', 'الشرقاوي', 'المرابط',
        'أزرق', 'بلمهدي', 'الرامي', 'الكتاني', 'الوزاني', 'بوكرين', 'الحسناوي',
        'الصقلي', 'أيت الطالب', 'بنسعيد', 'الفيلالي', 'الخليفي', 'بورقعة',
    ];

    public const TEACHER_NAMES = [
        'فاطمة الزهراء بنعلي',
        'خالد السباعي',
        'نعيمة الحضري',
        'عبد الحق بلحاج',
        'سعاد العمراني',
    ];

    /** يعيد اسم تلميذ كامل مع الجنس. */
    public static function studentName(int $index): array
    {
        $female = $index % 2 === 1;
        $pool = $female ? self::FEMALE_NAMES : self::MALE_NAMES;
        $first = $pool[intdiv($index, 2) % count($pool)];
        $family = self::FAMILY_NAMES[$index % count(self::FAMILY_NAMES)];

        return [
            'name' => $first.' '.$family,
            'gender' => $female ? 'female' : 'male',
        ];
    }

    public static function guardianName(int $index, string $childName): string
    {
        $parts = preg_split('/\s+/u', trim($childName)) ?: [];
        $family = (string) end($parts);
        $first = self::MALE_NAMES[($index * 3 + 5) % count(self::MALE_NAMES)];

        return $first.' '.$family;
    }

    public static function phone(int $index): string
    {
        return '06'.str_pad((string) (10000000 + ($index * 137) % 89999999), 8, '0', STR_PAD_LEFT);
    }
}
