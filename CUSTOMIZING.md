# Make it yours

Start the site first, as the [README](README.md) shows. Most changes need no programming.

## In the admin area

Sign in and use the menu:

| Menu | What you change there |
| --- | --- |
| Page texts | Every title, text and background picture, page by page. Put words between `*stars*` to show them in the accent color |
| Page lists | Officials, what you offer, community photos, the team, partner logos and footer links |
| News | News, articles, projects and announcements |

Clear out the made-up content with `php artisan app:sample-data --remove`. Your own content stays.

## Name, logo, colors and barangays

All of these are in `config/site.php`:

| Setting | What it changes |
| --- | --- |
| `name`, `place` | The browser tab, the emails and the PDF receipts |
| `logo`, `favicon` | Put your files in `public/images` and write their names here |
| `colors` | Any CSS color, on every page at once |
| `barangays` | The choices on the forms. It starts with those of Cebu City |
| `services` | Set one to `false` to take that form off the site |
| `community_tax` | The numbers behind the cedula tax |
| `announcement_categories`, `business_types`, `civil_statuses`, `official_positions` | The choices in those lists |
| `per_page`, `uploads` | How long lists are, and which pictures can be uploaded |

Reload the page to see a change. On a live site, run `php artisan optimize` first.

Keep a choice in its list while old requests or announcements still use it.

The words "LGU Connect" in the header are part of the logo picture, so replace `logo`. The large logo in the footer is changed in the admin area, under **Page texts**, **Footer**. Set `APP_NAME` in `.env` to your new name as well.

## Fonts and styles

The fonts are at the top of `resources/css/app.css`. To use another one from [Fontsource](https://fontsource.org), install it with npm, import it there, and change the `--font-` line. Run `npm run build` afterwards, or keep `composer dev` running while you edit.

## Add a text that admins can edit

1. Add it to a page in `config/content.php`:

   ```php
   'home_welcome' => ['label' => 'Welcome line', 'type' => 'text', 'default' => 'Welcome!'],
   ```

2. Print it in a page in `resources/views/site`:

   ```blade
   <p>{{ content('home_welcome') }}</p>
   ```

It now shows up in the admin area. Use `{{ rich(content('home_welcome')) }}` instead if stars should highlight words.

## Add a kind of content

For example events. `app/Http/Controllers/Admin/OfferController.php` is the shortest complete example to copy.

1. Create the table with `php artisan make:migration`, and the model in `app/Models`.
2. Add a controller that extends `RecordController`. You only list the fields, their rules and the columns of the table. Listing, searching, sorting, pictures and deleting come with it.
3. Add its form in `resources/views/admin/records/forms`.
4. Add its address in `routes/admin.php` and its menu entry in `app/Support/AdminMenu.php`.
5. Add the table's name to `app/Support/DataTables.php`, so that it moves along when you switch databases.

## Add an online service

The top of `app/Enums/RequestType.php` lists the steps. Tracking, the receipt, the dashboard and the admin pages follow from it.

## Before you share your version

Run `composer lint`, `composer test` and `npm run build`. Never share `.env`, `database/database.sqlite` or `public/uploads`, because they hold passwords, personal details and your pictures.
