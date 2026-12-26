# rika-portfolio

Personal portfolio web application built with Laravel 11, PHP 8.4, Inertia.js, Vue, Vite, and SQLite, deployed on Render.com (Docker).

- Live URL: https://rika-portfolio.onrender.com
- GitHub Repository: https://github.com/erikaaguillon-wq/rika-portfolio

## Setup & Run Instructions
1. Clone and enter the repository:
   git clone https://github.com/erikaaguillon-wq/rika-portfolio.git
   cd rika-portfolio
2. Install dependencies and prepare environment (keep `.env` and secrets out of Git):
   composer install
   cp .env.example .env
   php artisan key:generate
   npm ci
   npm run build
3. Run the app locally:
   php artisan serve

## Database Setup & Demo Owner Account
- Database: SQLite (`database/database.sqlite`).
- Create the SQLite file and run migrations:
  type nul > database\database.sqlite
  php artisan migrate
- Note: `DatabaseSeeder.php` guards seeding to `local` (`app()->environment('local')`) so production builds (`composer install --no-dev`) do not fail due to missing Faker.
- Create a demo owner account via Tinker:
  php artisan tinker
  \App\Models\User::firstOrCreate(['email' => 'owner@example.com'], ['name' => 'Demo Owner', 'password' => \Illuminate\Support\Facades\Hash::make('ChangeMe123!')]);

## Screenshots
- **Public Portfolio:** ![Public Portfolio](docs/screenshots/portfolio.png)
- **Dashboard:** ![Dashboard](docs/screenshots/dashboard.png)

## Browser Checks Summary
- Verified `https://rika-portfolio.onrender.com` in an Incognito window after forcing HTTPS (`URL::forceScheme('https')`) and guarding `DatabaseSeeder`.
- Checked DevTools Console and Network: Vite assets load over HTTPS with no mixed-content errors blocking the page.

## Deployment & Known Limitations
- The live deployment at `https://rika-portfolio.onrender.com` is accessible over HTTPS and displays the public portfolio and build assets.
- Because the Render Free tier does not provide Web Shell access and uses ephemeral SQLite storage (without persistent disk/interactive production seeding), live authentication on the hosted login interface is not guaranteed; the full authenticated login and dashboard walkthrough is demonstrated in the video recording below and verified locally.

## Video Demonstration
- Link: <paste playable screen recording link here>