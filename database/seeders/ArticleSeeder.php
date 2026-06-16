<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Article::create([
            'title' => 'Як правильно заварювати Пуер: 5 порад майстра',
            'slug' => 'yak-pravylno-zavaryuvaty-puer',
            'tag' => 'Ритуали',
            'image' => 'https://prosvetlenie.com.ua/ua/wp-content/uploads/2023/08/how-to-brew-pu-erh-tea.jpg',
            'excerpt' => 'Розповідаємо про метод проливів, ідеальну температуру води, вибір глиняного посуду та чому перший пролив листа завжди потрібно безжально зливати...',
            'content' => '<p>Тут буде повний текст статті про пуер...</p>',
            'published_at' => now(),
        ]);

        Article::create([
            'title' => 'Вплив чаю Габа на нервову систему та якість сну',
            'slug' => 'vplyv-chayu-gaba-na-nervovu-systemu',
            'tag' => 'Здоров\'я',
            'image' => 'https://tea-puer.com.ua/image/1%20photo%20card/vliyanie%20chaya%20na%20son.jpg',
            'excerpt' => 'Чому цей улун став справжнім хітом серед мешканців мегаполісів? Детально розбираємо, як підвищена концентрація ГАМК допомагає боротися зі стресом.',
            'content' => '<p>Тут буде повний текст статті про Габу...</p>',
            'published_at' => now(),
        ]);

        Article::create([
            'title' => 'Таємниця чайних фігурок: навіщо оживляти іграшки',
            'slug' => 'taemnytsya-chaynykh-fihurok',
            'tag' => 'Культура',
            'image' => 'https://nicetea.ua/uploads/webpn/uploads/images/articles/20250201_tea-figurines-the-magic-of-tradition-and-the-harmony-of-your-tea-ceremony/20250201_04.webp?1738418250498',
            'excerpt' => 'Маленька трипала жаба або фігурка міфічного дракона на чабані — це не просто елемент декору. Дізнаємося про глибоку символіку та традицію напоювання.',
            'content' => '<p>Тут буде повний текст статті про фігурки...</p>',
            'published_at' => now(),
        ]);
    }
}