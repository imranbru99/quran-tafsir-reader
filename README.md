# Tafsirdesk

Tafsirdesk stores a note on one ayah, the mufassir you read, and the point you intend to teach from that note.

![List in Tafsirdesk](docs/screenshots/list.svg)

![Form in Tafsirdesk](docs/screenshots/form.svg)

![Pocket view of Tafsirdesk](docs/screenshots/pocket.svg)

Tafsirdesk is a Islam desk for **Quran Tafsir Reader**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Tafsir** and **Households**.

## Why it exists now

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Tafsirdesk, that week is not a banner. You open **Tafsir** and write **Ayah** while the date is still true. Tafsirdesk stores a note on one ayah, the mufassir you read, and the point you intend to teach from that note.

## Pictures

The three pictures are this product. The list shows saved tafsir rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Ayah | `ayah_ref` | string | written by the steward |
| Mufassir | `mufassir` | string | written by the steward |
| Read | `read_on` | date | written by the steward |
| Point to teach | `teach_point` | string | written by the steward |
| Volume | `volume` | string | written by the steward |
| Will teach | `will_teach` | bool | written by the steward |
| Excerpt | `excerpt` | text | written by the steward |

**Ayah.** On the Tafsir form this is the string a steward fills for Tafsirdesk. A saved example from the seeder looks like: Ayah 1.

**Mufassir.** On the Tafsir form this is the string a steward fills for Tafsirdesk. A saved example from the seeder looks like: Mufassir 1.

**Read.** On the Tafsir form this is the date a steward fills for Tafsirdesk. A saved example from the seeder looks like: 2026-12-02.

**Point to teach.** On the Tafsir form this is the string a steward fills for Tafsirdesk. A saved example from the seeder looks like: Point to teach 1.

**Volume.** On the Tafsir form this is the string a steward fills for Tafsirdesk. A saved example from the seeder looks like: Volume 1.

**Will teach.** On the Tafsir form this is the bool a steward fills for Tafsirdesk. A saved example from the seeder looks like: yes.

**Excerpt.** On the Tafsir form this is the text a steward fills for Tafsirdesk. A saved example from the seeder looks like: Notes for excerpt on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Sample entries

| Ayah | Mufassir | Read | Point to teach | Volume | Will teach | Excerpt |
| --- | --- | --- | --- | --- | --- | --- |
| Ayah 1 | Mufassir 1 | 2026-12-02 | Point to teach 1 | Volume 1 | yes | Notes for excerpt on record 1. |
| Ayah 2 | Mufassir 2 | 2026-12-03 | Point to teach 2 | Volume 2 | no | Notes for excerpt on record 2. |
| Ayah 3 | Mufassir 3 | 2026-12-04 | Point to teach 3 | Volume 3 | yes | Notes for excerpt on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The second desk

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Tafsir can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Bring it up

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## After sign-in

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts tafsir rows and households.
3. Open **Tafsir**. Edit a seeded row or create one.
4. Fill Ayah, Mufassir, Read, Point to teach, Volume, Will teach, Excerpt.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## What it will not decide

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Tafsirdesk does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Later

- Export `tafsir_notes` when a household asks for its own copy.
- Remind stewards the day before a dated **Mufassir** falls due.
- Let two people edit the same Tafsirdesk row without overwriting each other’s last note.
- Keep a weekly digest that lists open tafsir rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

