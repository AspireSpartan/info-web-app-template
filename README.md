# INFO-WEB-APP

A website for a Philippine local government that is ready to use and easy to change. Visitors read news, articles, projects and announcements, and send three kinds of requests: a cedula application, a business permit application and a report of a concern. Admins answer the requests and edit every page.

It runs on your own computer, with no account to create. It's free and open source: use it, change it, and share it. The names, articles and pictures that come with it are made up.

## Getting started

You need:

- [PHP](https://www.php.net/downloads) 8.2 or newer, with the `pdo_sqlite`, `mbstring`, `fileinfo` and `dom` extensions. [XAMPP](https://www.apachefriends.org) and [Laravel Herd](https://herd.laravel.com) have them.
- [Composer](https://getcomposer.org)
- [Node.js](https://nodejs.org) 22.12 or newer

Download this project (the green **Code** button on GitHub, then **Download ZIP**), unzip it, and open a terminal in its folder.

1. `composer setup` installs everything, creates your `.env` file and prepares the database. Run it again after you download a new version.
2. `php artisan app:sample-data` adds made-up content, so there is something to look at. Skip it to start empty.
3. `php artisan app:admin` creates your admin account.
4. `php artisan serve` starts the site. Open http://127.0.0.1:8000, and sign in at http://127.0.0.1:8000/sign-in.

**Next:** put in your own name, logo, colors and barangays with [CUSTOMIZING.md](CUSTOMIZING.md).

| Command | What it does |
| --- | --- |
| `php artisan serve` | Starts the site |
| `composer dev` | Starts the site, with pages that refresh while you edit styles and scripts |
| `npm run build` | Builds the styles and scripts again after you changed them |
| `php artisan app:admin` | Adds an admin, or sets a new password for one |
| `php artisan app:sample-data` | Adds the made-up content. Add `--remove` to take it out. Your own content stays |
| `php artisan app:use-database` | Switches to another database (see below) |
| `composer lint`, `composer test` | Check your changes. Every pull request runs them. `composer format` fixes the code style |

## Choosing a database

The site starts with SQLite, which is one file and needs nothing installed. You can switch at any time:

1. Fill in the block of your database in `.env`. Create an empty database in it first, if it has none.
2. Run one of these:

| Database | Command |
| --- | --- |
| SQLite | `php artisan app:use-database sqlite` |
| MySQL or MariaDB (XAMPP) | `php artisan app:use-database mysql` |
| PostgreSQL | `php artisan app:use-database pgsql` |
| Supabase | `php artisan app:use-database supabase` |

The command connects, creates the tables, and only then changes `.env`. If something is wrong, it says so and the site keeps the database it had. Restart `php artisan serve` afterwards.

Add `--copy` to take all your data along, including admin accounts. The new database must still be empty.

PHP needs the matching extension: `pdo_mysql` for MySQL, `pdo_pgsql` for PostgreSQL and Supabase. In XAMPP, remove the `;` before `extension=pdo_pgsql` in `php.ini`.

**For Supabase:** create a project, press **Connect** and copy the details of the **Session pooler**. The site uses Supabase as its database only. Pictures stay in `public/uploads`, and admins sign in with the site's own accounts. Row Level Security is switched on for every table, so nobody can read them through Supabase's public address.

**From an older version of this app:** the tables are different now, so start with a new, empty database.

## Where things are

| Where | What's in it |
| --- | --- |
| `config/site.php` | The settings: name, logo, colors, barangays, services, tax |
| `config/content.php` | Every text and picture that admins can edit, with its starting value |
| `.env` | Passwords and database details. Never committed |
| `routes/web.php`, `routes/admin.php` | The address of every page |
| `app/Http/Controllers/Site` | The public pages |
| `app/Http/Controllers/Admin` | The admin area. `RecordController` does the listing, saving and deleting for all kinds of content |
| `app/Http/Requests` | What each public form accepts |
| `app/Models`, `app/Enums` | The data, and fixed lists such as the statuses of a request |
| `app/Support` | Shared helpers: pictures, the tax, the PDF receipt, switching databases |
| `resources/views/components` | Parts shared by several pages: `ui` everywhere, `form` for fields, `site` and `admin` for one side |
| `resources/views/site`, `resources/views/admin` | The pages |
| `public/images` | The pictures that come with the app |
| `public/uploads` | The pictures that admins upload. Never committed |
| `tests` | The automatic checks |

If a second page needs a part of another page, move it to `components` instead of copying it.

## Requests

A visitor who sends a form gets a reference number, such as `CT-2601-ABCD1234`, and a PDF receipt. The receipt can be downloaded for one day. After that, the number still shows the status under **Track a request**, without any personal details.

The server works out the community tax: 5 pesos plus 1 peso for every 1,000 pesos earned, up to 5,000 extra. The numbers are in `config/site.php`. No payment is taken, and the receipt is not the certificate or the permit itself.

## Email

At first, emails are only written to `storage/logs/laravel.log`. That includes the link of **Forgot password?**, so you can test it. To really send them, set `MAIL_MAILER=smtp` and fill in the other `MAIL_` lines in `.env` with the details of your email provider.

Contact messages are always saved in the admin area. They are also emailed to `SITE_NOTIFY_EMAIL` when you fill it in.

## Your data

With SQLite, everything is in `database/database.sqlite`, and the uploaded pictures are in `public/uploads`. To make a backup, stop the site and copy both. With another database, make the backup there.

Pictures can be up to 5 MB, but PHP often allows only 2 MB. To raise that, set `upload_max_filesize = 5M` and `post_max_size = 32M` in `php.ini`.

## Before you put it online

- In `.env`, set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` to your https address (the site answers only at that address), and `SESSION_SECURE_COOKIE=true`. With debug on, an error page can show your settings to visitors.
- Point the web server at the `public` folder, not at the project folder.
- Run `composer install --no-dev`, `npm run build` and `php artisan optimize`. Run `php artisan optimize` again after each change to `.env` or `config`.
- Behind a proxy or load balancer, [tell Laravel to trust it](https://laravel.com/docs/12.x/requests#configuring-trusted-proxies). Otherwise all visitors share one limit on how often they can send forms.
- The forms collect names, addresses and incomes. Under the Data Privacy Act of 2012, you must say why you collect them, protect them, and delete them when they are no longer needed. This app has no privacy notice yet, and it does not delete old requests by itself.
- Every account is a full admin. Give one only to people you trust.

## License

[MIT](LICENSE). The fonts and icons are installed from npm and have their own open licenses: SIL Open Font License for the fonts and [Font Awesome Free](https://fontawesome.com/license/free) for the icons.
