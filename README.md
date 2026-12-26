# MathLexicon

Matematika terminlarining qoraqalpoq tilidagi izohli onlayn lug'ati: [mathlexicon.uz](https://mathlexicon.uz).

Har bir termin qoraqalpoq, rus va ingliz tillarida berilgan, izohlardagi formulalar KaTeX bilan chiqariladi. Lug'at ikki kitobdan iborat, jami 2449 ta termin.

Loyiha IZ-2020082938 «Matematika fanidan qoraqalpoq tilidagi izohli lug'at va uning onlayn-platformasini yaratish» innovatsion loyihasi doirasida yaratilgan.

Android ilova: [Google Play](https://play.google.com/store/apps/details?id=com.karsu.mathematic)

## Imkoniyatlar

- Uch tilda qidiruv, har bir sahifada
- Kitoblar va harflar bo'yicha ro'yxat, qoraqalpoq alifbosi tartibida
- Izohdagi `qarań: TERMIN` matnlaridan o'sha terminga havola
- Terminlarni saqlab qo'yish va pikir yozish
- Terminlar va foydalanuvchilar uchun admin panel
- Mobil ilova uchun REST API

## Texnologiyalar

PHP 8.4, Laravel 13, MySQL yoki MariaDB, Laravel Sanctum, spatie/laravel-permission, AdminLTE 3, Bootstrap 5, jQuery, KaTeX.

Sayt CSS va JS fayllari `public/frontend` da tayyor turadi, shuning uchun `npm` bilan yig'ish shart emas.

## O'rnatish

```bash
git clone https://github.com/geldibayev/matematika.git
cd matematika
composer install
cp .env.example .env
php artisan key:generate
```

Bo'sh baza yarating va `.env` ni to'ldiring:

| O'zgaruvchi | Vazifasi |
|---|---|
| `APP_URL` | sayt manzili |
| `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | bazaga ulanish |
| `SUPER_ADMIN_PASSWORD`, `COMMENTATOR_PASSWORD`, `BEGENCH_PASSWORD`, `MUHAMMED_PASSWORD`, `NAWRIZ_PASSWORD`, `DAMIR_PASSWORD` | seeder yaratadigan foydalanuvchilar paroli, hammasi majburiy |

So'ng jadvallarni yaratib, ma'lumotlarni yuklang:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Sayt `http://127.0.0.1:8000` da, admin panel `/admin` da ochiladi. Foydalanuvchilar emaili `database/seeders/DatabaseSeeder.php` da.

## Terminlar ma'lumoti

Terminlar `database/seeders/data/terms.json` da saqlanadi va `migrate --seed` paytida bazaga yoziladi. Bu 2026-yil 3-dekabrdagi nusxa: admin paneldan keyin kiritilgan terminlar unga avtomatik tushmaydi, terminlarga biriktirilgan rasmlar ham unda yo'q. Shuning uchun serverda baza va `storage/app/public` papkasidan muntazam nusxa olib turing.

## Rollar

| Rol | Huquqi |
|---|---|
| `super_admin` | terminlar va foydalanuvchilarni boshqarish, saytda pikir yozish |
| `admin` | terminlarni boshqarish, saytda pikir yozish |
| `commentator` | saytda va API orqali pikir yozish |
| `user` | terminlarni saqlab qo'yish |

## API

Barcha manzillar `/api` bilan boshlanadi. 🔒 belgilanganlariga `Authorization: Bearer <token>` sarlavhasi kerak.

| Metod | Manzil | Vazifasi |
|---|---|---|
| POST | `/register`, `/login` | ro'yxatdan o'tish, kirish (token qaytaradi) |
| GET | `/term` | barcha terminlar, eng ko'p o'qilganlari oldin |
| GET | `/term/{id}` | bitta termin |
| GET | `/search?search=...` | uch tilda, nom boshidan qidirish |
| GET | `/categories` | harflar ro'yxati |
| GET | `/category/{id}` | bitta harfdagi terminlar |
| GET | `/comments/{term}` | termin pikirlari |
| GET 🔒 | `/user-info` | foydalanuvchi ma'lumoti |
| GET 🔒 | `/user-favorites` | saqlangan terminlar |
| GET 🔒 | `/toggle-favorite/{term}` | saqlash yoki saqlanganlardan olib tashlash |
| POST 🔒 | `/comment` | pikir yozish (faqat `commentator`) |
| POST 🔒 | `/comment/{id}/update`, `/comment/{id}/delete` | o'z pikirini tahrirlash, o'chirish |
| POST 🔒 | `/logout` | chiqish |

## Testlar va kod uslubi

```bash
php artisan test
vendor/bin/pint --dirty
```

Testlar `.env` dagi bazada ishlaydi, shuning uchun avval migratsiyalar bajarilgan bo'lishi kerak. Yozgan ma'lumotlari tranzaksiya bilan qaytariladi. Yangi testlarda `RefreshDatabase` ishlatmang: u shu bazani tozalab yuboradi.

## Serverda yangilash

```bash
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
```

Serverda `.env` da `APP_ENV=production` va `APP_DEBUG=false` bo'lsin.
