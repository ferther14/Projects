# QataMe+ Dashboard Recreation (CodeIgniter-style)

This project recreates the public dashboard UI from `https://qatamekcd.pythonanywhere.com/` using a simple MVC structure modeled after CodeIgniter.

## Run locally

```bash
php -S localhost:8080 -t public
```

Then open `http://localhost:8080`.

## Project structure

- `app/Controllers/Home.php` – Dashboard controller and sample training data.
- `app/Views/dashboard.php` – UI recreation of the dashboard.
- `app/Config/Routes.php` – Route map.
- `public/index.php` – Front controller bootstrap.

> Note: The environment blocked downloading the official CodeIgniter package, so this uses a lightweight CodeIgniter-style structure to keep it runnable in this container.
