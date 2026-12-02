# Granthashala

Granthashala shelves a title, the author, the shelf, and the person who borrowed it from the temple library.

![List in Granthashala](docs/screenshots/list.svg)

![Form in Granthashala](docs/screenshots/form.svg)

![Pocket view of Granthashala](docs/screenshots/pocket.svg)

Granthashala is a Hinduism desk for **Hindu Book Library**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Library** and **Families**.

## December 2026

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Granthashala, that week is not a banner. You open **Library** and write **Title** while the date is still true. Granthashala shelves a title, the author, the shelf, and the person who borrowed it from the temple library.

## How it looks

The three pictures are this product. The list shows saved library rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Columns

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Title | `book_title` | string | written by the steward |
| Author | `author_name` | string | written by the steward |
| Shelf | `shelf_code` | string | written by the steward |
| Borrowed | `borrowed_on` | date | written by the steward |
| Borrower | `borrower` | string | written by the steward |
| Returned | `returned` | bool | written by the steward |
| Subject | `subject` | text | written by the steward |

**Title.** On the Library form this is the string a steward fills for Granthashala. A saved example from the seeder looks like: Title 1.

**Author.** On the Library form this is the string a steward fills for Granthashala. A saved example from the seeder looks like: Author 1.

**Shelf.** On the Library form this is the string a steward fills for Granthashala. A saved example from the seeder looks like: Shelf 1.

**Borrowed.** On the Library form this is the date a steward fills for Granthashala. A saved example from the seeder looks like: 2026-12-02.

**Borrower.** On the Library form this is the string a steward fills for Granthashala. A saved example from the seeder looks like: Borrower 1.

**Returned.** On the Library form this is the bool a steward fills for Granthashala. A saved example from the seeder looks like: yes.

**Subject.** On the Library form this is the text a steward fills for Granthashala. A saved example from the seeder looks like: Notes for subject on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## A worked example

| Title | Author | Shelf | Borrowed | Borrower | Returned | Subject |
| --- | --- | --- | --- | --- | --- | --- |
| Title 1 | Author 1 | Shelf 1 | 2026-12-02 | Borrower 1 | yes | Notes for subject on record 1. |
| Title 2 | Author 2 | Shelf 2 | 2026-12-03 | Borrower 2 | no | Notes for subject on record 2. |
| Title 3 | Author 3 | Shelf 3 | 2026-12-04 | Borrower 3 | yes | Notes for subject on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## Families

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Library can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Daily use

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts library rows and families.
3. Open **Library**. Edit a seeded row or create one.
4. Fill Title, Author, Shelf, Borrowed, Borrower, Returned, Subject.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Boundaries

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Granthashala does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Next

- Export `grantha_books` when a household asks for its own copy.
- Remind stewards the day before a dated **Author** falls due.
- Let two people edit the same Granthashala row without overwriting each other’s last note.
- Keep a weekly digest that lists open library rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

