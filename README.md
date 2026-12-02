# Teamprogress

Teamprogress is a person's percent for the week and the sentence they would say in standup.

![List of Team Progress records in Teamprogress](docs/screenshots/list.svg)

![New Progress form in Teamprogress](docs/screenshots/form.svg)

![Pocket view of Teamprogress](docs/screenshots/pocket.svg)

Teamprogress is the Team Progress for a person in Helsinki. The only working list in the admin is **Progress**. Records live in `team_progresses`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Teamprogress when they need person written down before the day moves on. Teamprogress is a person's percent for the week and the sentence they would say in standup. The city on the home page is Helsinki because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Progress, and add a row. Each row is one team progress entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Teamprogress screens, not a shared mock. The list shows saved rows. The form shows a new progress entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Person, Week, Percent, Standup line.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Person | `person` | string | free value |
| Week | `week_of` | date | free value |
| Percent | `percent` | int | free value |
| Standup line | `standup` | text | free value |

- **Person** (`person`) is the string a person fills when they are working in Teamprogress. On the Progress screen it is not optional decoration. Example: Person 1.
- **Week** (`week_of`) is the date a person fills when they are working in Teamprogress. On the Progress screen it is not optional decoration. Example: 2026-12-02.
- **Percent** (`percent`) is the int a person fills when they are working in Teamprogress. On the Progress screen it is not optional decoration. Example: 3.
- **Standup line** (`standup`) is the text a person fills when they are working in Teamprogress. On the Progress screen it is not optional decoration. Example: Notes for standup line on record 1..

## Three saved records

| Person | Week | Percent | Standup line |
| --- | --- | --- | --- |
| Person 1 | 2026-12-02 | 3 | Notes for standup line on record 1. |
| Person 2 | 2026-12-03 | 7 | Notes for standup line on record 2. |
| Person 3 | 2026-12-04 | 11 | Notes for standup line on record 3. |

Read the first row as a real entry a person in Helsinki would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many progress rows exist.
3. Open **Progress**.
4. Create a row. Start with **Person**.
5. Fill Week, Percent, Standup line.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Teamprogress does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on team progress.

## What ships next

- Export the `team_progresses` table when a person asks for their own copy.
- Remind Helsinki users the day before a dated **Week** falls due.
- Let two people share one Teamprogress login without overwriting each other's last edit.
- Add a quiet weekly email that lists open progress rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

