<?php

namespace Database\Seeders;

use App\Models\ReleaseNote;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReleaseNoteSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $notes = [
            [
                'version'     => '1.1',
                'title'       => 'تقييم الطلبات بعد الحل',
                'description' => "بعدما يقوم الدعم بحل طلبك، أصبح بإمكانك تقييم الطلب باختيار أحد خيارين:\n\n- نعم تم الحل\n- لا لم يتم الحل\n\nيمكنك تغيير اختيارك في أي وقت، ويتم إرسال تقييمك مباشرة للفريق المسؤول.",
                'image_path'  => 'release_notes/rating.svg',
            ],
            [
                'version'     => '1.2',
                'title'       => 'إرفاق صور في التعليقات',
                'description' => "الآن يمكنك إرفاق صورة مع أي تعليق أو رد داخل الطلب (اختياري)، لتوضيح مشكلتك أو المطلوب منه بشكل أسرع وأوضح، وتكون الصورة ظاهرة داخل فقاعة التعليق.",
                'image_path'  => 'release_notes/comment-image.svg',
            ],
            [
                'version'     => '1.3',
                'title'       => 'تحديد المنصة والمرحلة',
                'description' => "عند تقديم طلب جديد أصبح عليك تحديد:\n\n- المنصة المستهدفة: ويب أو موبايل\n- المرحلة: من المرحلة 1 إلى المرحلة 5\n\nهذه البيانات تساعد فريق الدعم في فهم طلبك والوصول للحل بشكل أسرع.",
                'image_path'  => 'release_notes/platform-phase.svg',
            ],
            [
                'version'     => '1.4',
                'title'       => 'رفض الطلبات مع توضيح السبب',
                'description' => "في حال رفض الطلب من قبل الإدارة، ستصلك رسالة وإشعار يوضحان سبب الرفض، مع إمكانية ظهور سبب الرفض داخل صفحة الطلب نفسها.",
                'image_path'  => 'release_notes/rejection.svg',
            ],
            [
                'version'     => '1.5',
                'title'       => 'تصميم جديد لواجهة رفع الطلبات',
                'description' => "قمنا بإعادة تصميم صفحة رفع الطلب بشكل احترافي وأكثر وضوحاً، مع توسيط العناصر وتحسين طريقة اختيار الأولوية والمنصة والمرحلة وإرفاق الملفات.",
                'image_path'  => 'release_notes/design.svg',
            ],
        ];

        foreach ($notes as $note) {
            ReleaseNote::create($note);
        }
    }
}