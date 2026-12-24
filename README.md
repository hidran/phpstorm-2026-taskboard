# Taskboard

The sample application of the video course **PhpStorm Masterclass: AI Agents, Laravel, Docker and Xdebug**: a small JSON API
for projects and their tasks, built with Laravel 13 and PHP 8.5 and tested with Pest.

## Run it

You need PHP 8.5 or later and Composer.

```bash
git clone https://github.com/hidran/phpstorm-2026-taskboard.git
cd phpstorm-2026-taskboard
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

The API answers at `http://127.0.0.1:8000/api`. The data lives in a SQLite file, so there is no database server to install.

## The API

| Method | Route | What it does |
| --- | --- | --- |
| GET | `/api/projects` | Lists the projects |
| POST | `/api/projects` | Creates a project |
| GET | `/api/projects/{project}` | Shows a project |
| DELETE | `/api/projects/{project}` | Deletes a project |
| GET | `/api/projects/{project}/tasks` | Lists the tasks of a project |
| POST | `/api/projects/{project}/tasks` | Adds a task to a project |
| PATCH | `/api/tasks/{task}/complete` | Marks a task as done |

## Test it

```bash
composer test
```

## License

[MIT](LICENSE)
