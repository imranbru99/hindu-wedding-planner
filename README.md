# Vivahapatra

Vivahapatra follows a wedding from the muhurta and the priest to the mandap and the families who must be told.

![List in Vivahapatra](docs/screenshots/list.svg)

![Form in Vivahapatra](docs/screenshots/form.svg)

![Pocket view of Vivahapatra](docs/screenshots/pocket.svg)

Vivahapatra is a Hinduism desk for **Hindu Wedding Planner**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Weddings** and **Families**.

## The work this week

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Vivahapatra, that week is not a banner. You open **Weddings** and write **Couple** while the date is still true. Vivahapatra follows a wedding from the muhurta and the priest to the mandap and the families who must be told.

## Screens

The three pictures are this product. The list shows saved weddings rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Couple | `couple_names` | string | written by the steward |
| Muhurta | `muhurta_on` | datetime | written by the steward |
| Priest | `priest_name` | string | written by the steward |
| Mandap | `mandap` | string | written by the steward |
| Families told | `families_told` | bool | written by the steward |
| City | `city_name` | string | written by the steward |
| Note | `note` | text | written by the steward |

**Couple.** On the Weddings form this is the string a steward fills for Vivahapatra. A saved example from the seeder looks like: Couple 1.

**Muhurta.** On the Weddings form this is the datetime a steward fills for Vivahapatra. A saved example from the seeder looks like: 2026-12-02 07:30.

**Priest.** On the Weddings form this is the string a steward fills for Vivahapatra. A saved example from the seeder looks like: Priest 1.

**Mandap.** On the Weddings form this is the string a steward fills for Vivahapatra. A saved example from the seeder looks like: Mandap 1.

**Families told.** On the Weddings form this is the bool a steward fills for Vivahapatra. A saved example from the seeder looks like: yes.

**City.** On the Weddings form this is the string a steward fills for Vivahapatra. A saved example from the seeder looks like: City 1.

**Note.** On the Weddings form this is the text a steward fills for Vivahapatra. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Couple | Muhurta | Priest | Mandap | Families told | City | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Couple 1 | 2026-12-02 07:30 | Priest 1 | Mandap 1 | yes | City 1 | Notes for note on record 1. |
| Couple 2 | 2026-12-03 08:30 | Priest 2 | Mandap 2 | no | City 2 | Notes for note on record 2. |
| Couple 3 | 2026-12-04 09:30 | Priest 3 | Mandap 3 | yes | City 3 | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Weddings can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts weddings rows and families.
3. Open **Weddings**. Edit a seeded row or create one.
4. Fill Couple, Muhurta, Priest, Mandap, Families told, City, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Honest limits

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Vivahapatra does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `vivaha_plans` when a household asks for its own copy.
- Remind stewards the day before a dated **Muhurta** falls due.
- Let two people edit the same Vivahapatra row without overwriting each other’s last note.
- Keep a weekly digest that lists open weddings rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

