<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * Демонстраційні дані для захисту курсової роботи:
 *  - 1 адміністратор, 6 військовослужбовців;
 *  - 4 категорії;
 *  - 16 курсів (13 опублікованих, 2 чернетки, 1 архівний);
 *  - активні та скасовані заявки, 1 курс із повністю заповненими місцями.
 *
 * Пароль усіх демонстраційних облікових записів: password
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        $admin = User::factory()->admin()->create([
            'name' => 'Адміністратор навчального центру',
            'email' => 'admin@spec.test',
            'password' => $password,
        ]);

        $users = collect([
            ['Петренко Андрій', 'petrenko@spec.test'],
            ['Коваленко Олена', 'kovalenko@spec.test'],
            ['Шевчук Дмитро', 'shevchuk@spec.test'],
            ['Бондар Ірина', 'bondar@spec.test'],
            ['Мельник Тарас', 'melnyk@spec.test'],
            ['Ткаченко Максим', 'tkachenko@spec.test'],
        ])->map(fn ($u) => User::factory()->create([
            'name' => $u[0], 'email' => $u[1], 'password' => $password,
        ]));

        $categories = collect([
            'cyber' => 'Кібербезпека та кіберзахист',
            'comms' => 'Спеціальний зв\'язок',
            'crypto' => 'Криптографічний та технічний захист інформації',
            'it' => 'Інформаційно-комунікаційні системи',
        ])->map(fn ($name, $slug) => Category::create(['name' => $name, 'slug' => $slug]));

        // [категорія, назва, днів до початку, тривалість (дні), місць, статус]
        $courses = [
            ['cyber', 'Основи кіберзахисту інформаційно-комунікаційних систем', 7, 10, 20, 'published'],
            ['cyber', 'Моніторинг подій безпеки та реагування на кіберінциденти', 12, 14, 15, 'published'],
            ['cyber', 'Аналіз шкідливого програмного забезпечення', 20, 10, 3, 'published'],
            ['cyber', 'Захист вебзастосунків від типових атак', 28, 7, 18, 'published'],
            ['comms', 'Експлуатація засобів радіозв\'язку тактичної ланки', 9, 12, 25, 'published'],
            ['comms', 'Супутникові системи зв\'язку: розгортання та обслуговування', 16, 10, 12, 'published'],
            ['comms', 'Організація польових вузлів зв\'язку', 35, 14, 30, 'published'],
            ['crypto', 'Основи криптографічного захисту інформації', 10, 10, 16, 'published'],
            ['crypto', 'Технічний захист інформації на об\'єктах інформаційної діяльності', 24, 10, 14, 'published'],
            ['crypto', 'Інфраструктура відкритих ключів та електронні довірчі послуги', 40, 5, 20, 'published'],
            ['it', 'Адміністрування захищених мереж передачі даних', 14, 12, 18, 'published'],
            ['it', 'Адміністрування серверів Linux у захищеному середовищі', 21, 10, 15, 'published'],
            ['it', 'Резервне копіювання та відновлення інформаційних систем', 45, 5, 22, 'published'],
            ['cyber', 'Тестування на проникнення: базовий рівень', 60, 14, 10, 'draft'],
            ['comms', 'Цифрові радіорелейні лінії зв\'язку', 70, 10, 12, 'draft'],
            ['it', 'Віртуалізація та хмарні технології (потік 2025)', -300, 10, 20, 'archived'],
        ];

        $palette = ['cyber' => [14, 116, 144], 'comms' => [77, 92, 51], 'crypto' => [120, 53, 15], 'it' => [30, 58, 138]];

        $items = collect($courses)->map(function ($c, $i) use ($categories, $admin, $palette) {
            [$cat, $title, $inDays, $duration, $capacity, $status] = $c;
            $start = now()->addDays($inDays)->setTime(9, 0);

            $item = new Item([
                'category_id' => $categories[$cat]->id,
                'title' => $title,
                'description' => $this->description($title, $categories[$cat]->name, $duration),
                'starts_at' => $start,
                'ends_at' => (clone $start)->addDays($duration - 1)->setTime(17, 0),
                'capacity' => $capacity,
                'status' => $status,
                'image_path' => $this->makeCover($i, $palette[$cat]),
            ]);
            $item->created_by = $admin->id;
            $item->save();

            return $item;
        });

        // Заявки: [індекс курсу, індекси користувачів, статус]
        $plan = [
            [0, [0, 1, 2, 3], 'active'],
            [1, [0, 4], 'active'],
            [2, [1, 2, 5], 'active'],     // 3 з 3 — усі місця зайняті
            [4, [3, 4, 5], 'active'],
            [7, [0, 2], 'active'],
            [10, [1], 'active'],
            [15, [0, 3], 'active'],       // заявки на архівний курс
            [4, [0], 'cancelled'],
            [5, [1], 'cancelled'],
            [7, [5], 'cancelled'],
        ];

        foreach ($plan as [$itemIndex, $userIndexes, $status]) {
            foreach ($userIndexes as $u) {
                Application::create([
                    'user_id' => $users[$u]->id,
                    'item_id' => $items[$itemIndex]->id,
                    'status' => $status,
                ]);
            }
        }
    }

    private function description(string $title, string $category, int $days): string
    {
        return "Курс «{$title}» належить до напряму «{$category}» і призначений для підвищення кваліфікації "
            ."військовослужбовців підрозділів зв'язку та захисту інформації.\n\n"
            ."Тривалість навчання — {$days} днів. Програма поєднує теоретичні заняття, практичні роботи на "
            ."навчальних стендах і підсумкове тестування. Після успішного завершення слухачі отримують "
            ."свідоцтво про підвищення кваліфікації.\n\n"
            ."Вимоги до слухачів: базові знання за фахом, допуск до роботи з відповідними засобами, "
            ."погодження командира підрозділу.";
    }

    /**
     * Генерує обкладинку курсу засобами GD і зберігає у storage/app/public/items.
     */
    private function makeCover(int $i, array $rgb): ?string
    {
        if (! function_exists('imagecreatetruecolor')) {
            return null;
        }

        $w = 800;
        $h = 450;
        $img = imagecreatetruecolor($w, $h);
        [$r, $g, $b] = $rgb;

        for ($y = 0; $y < $h; $y++) {
            $k = 1 - $y / $h * 0.55;
            $c = imagecolorallocate($img, (int) ($r * $k), (int) ($g * $k), (int) ($b * $k));
            imageline($img, 0, $y, $w, $y, $c);
        }

        // Стилізована «мережа зв'язку»: вузли та лінії.
        mt_srand(1000 + $i);
        $line = imagecolorallocatealpha($img, 255, 255, 255, 95);
        $dot = imagecolorallocatealpha($img, 255, 255, 255, 40);
        $nodes = [];
        for ($n = 0; $n < 14; $n++) {
            $nodes[] = [mt_rand(30, $w - 30), mt_rand(30, $h - 30)];
        }
        foreach ($nodes as $a => $p) {
            foreach ($nodes as $bb => $q) {
                if ($a < $bb && hypot($p[0] - $q[0], $p[1] - $q[1]) < 260) {
                    imageline($img, $p[0], $p[1], $q[0], $q[1], $line);
                }
            }
        }
        foreach ($nodes as $p) {
            imagefilledellipse($img, $p[0], $p[1], 14, 14, $dot);
        }
        // Концентричні дуги — «радіохвилі».
        $arc = imagecolorallocatealpha($img, 255, 255, 255, 70);
        imagesetthickness($img, 3);
        for ($k = 1; $k <= 4; $k++) {
            imagearc($img, $w - 120, $h - 90, 60 * $k, 60 * $k, 200, 340, $arc);
        }

        ob_start();
        imagepng($img);
        $png = ob_get_clean();

        $path = 'items/demo-'.($i + 1).'.png';
        Storage::disk('public')->put($path, $png);

        return $path;
    }
}
