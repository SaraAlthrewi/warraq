<?php

namespace Database\Seeders;

use App\Enums\Mood;
use App\Models\Quote;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Demo content for presentations: three readers, bilingual quotes in every chapter,
 * a few "Inspired me" marks (some recent, some old) and a small collection.
 *
 * All demo accounts use the password "password".
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $sara = $this->reader('Sara Altherwi', 'sara@quoteit.test');
        $faisal = $this->reader('Faisal Alharbi', 'faisal@quoteit.test');
        $noura = $this->reader('Noura Alqahtani', 'noura@quoteit.test');

        if (Quote::query()->whereIn('user_id', [$sara->id, $faisal->id, $noura->id])->exists()) {
            $this->command?->info('Demo quotes already exist; nothing to do.');

            return;
        }

        // [author, mood, text, days ago]
        $pages = [
            [$sara, Mood::Wisdom, 'A book is a dream that you hold in your hands.', 30],
            [$faisal, Mood::Motivation, 'ابدأ من حيث أنت، استخدم ما لديك، وافعل ما تستطيع.', 27],
            [$noura, Mood::Calm, 'الهدوء ليس غياب العاصفة، بل السلام في وسطها.', 25],
            [$sara, Mood::Love, 'Where there is love there is life.', 22],
            [$faisal, Mood::Sadness, 'Tears are words the heart cannot say.', 20],
            [$noura, Mood::Wisdom, 'العلم في الصغر كالنقش على الحجر.', 18],
            [$sara, Mood::Motivation, 'The secret of getting ahead is getting started.', 15],
            [$faisal, Mood::Calm, 'Almost everything will work again if you unplug it for a few minutes, including you.', 12],
            [$noura, Mood::Love, 'الحب أن تجد في شخص واحد وطناً كاملاً.', 10],
            [$sara, Mood::Sadness, 'بعض الأبواب تُغلق لأن الطريق لم يكن لك.', 8],
            [$faisal, Mood::Wisdom, 'The only true wisdom is in knowing you know nothing.', 6],
            [$noura, Mood::Motivation, 'كل خطوة صغيرة اليوم هي مسافة كبيرة غداً.', 4],
            [$sara, Mood::Calm, 'اجلس، تنفّس، واترك اليوم يمرّ بسلام.', 3],
            [$faisal, Mood::Love, 'نحن لا نختار من نحب، لكننا نختار كيف نحب.', 2],
            [$noura, Mood::Wisdom, 'من لم يذق مرّ التعلّم ساعة، تجرّع ذلّ الجهل طول حياته.', 1],
        ];

        $quotes = collect($pages)->map(function (array $page) {
            [$author, $mood, $content, $daysAgo] = $page;
            $when = now()->subDays($daysAgo)->setTime(10 + $daysAgo % 9, 15);

            return Quote::factory()->for($author)->inMood($mood)->create([
                'content' => $content,
                'created_at' => $when,
                'updated_at' => $when,
            ]);
        });

        // "Inspired me" marks: [reader, page index, days ago]. Marks older than 7 days do not count for the week.
        $marks = [
            [$faisal, 0, 1], [$noura, 0, 2], [$sara, 1, 1], [$noura, 1, 3], [$sara, 2, 2],
            [$faisal, 8, 1], [$sara, 8, 1], [$faisal, 9, 0], [$sara, 10, 0], [$noura, 10, 0],
            [$faisal, 14, 0], [$sara, 14, 0], [$faisal, 3, 12], [$noura, 3, 15], [$sara, 4, 20],
        ];

        DB::table('inspirations')->insert(collect($marks)->map(fn (array $mark) => [
            'user_id' => $mark[0]->id,
            'quote_id' => $quotes[$mark[1]]->id,
            'created_at' => now()->subDays($mark[2])->subHours(3),
            'updated_at' => now()->subDays($mark[2])->subHours(3),
        ])->all());

        // Sara keeps a small collection.
        DB::table('saved_quotes')->insert(collect([2, 5, 8, 10])->map(fn (int $index, int $order) => [
            'user_id' => $sara->id,
            'quote_id' => $quotes[$index]->id,
            'created_at' => now()->subDays(4 - $order),
            'updated_at' => now()->subDays(4 - $order),
        ])->all());
    }

    private function reader(string $name, string $email): User
    {
        return User::query()->firstOrCreate(['email' => $email], [
            'name' => $name,
            'password' => 'password',
        ]);
    }
}
