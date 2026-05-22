
# LikeSpaid
  

## Requirements

  

- PHP 8.3 or newer

- Composer

- Node.js and npm

- MySQL

- PHP extensions required by Laravel and Filament

- Enable `intl` in PHP for Filament if it is not already enabled

  

## Setup After Cloning

  

Install PHP dependencies:

  

```bash

composer  install

```

  

Install frontend dependencies:

  

```bash

npm  install

```

  

Copy the environment file:

  

```bash

cp  .env.example  .env

```

  


  

Generate the application key:

  

```bash

php  artisan  key:generate

```

  

## Database Setup

  

Create a MySQL database, for example:

  

```sql

CREATE  DATABASE  `spaid-clone`;

```

  

Update `.env` with your MySQL credentials:

  

```env

DB_CONNECTION=mysql

DB_HOST=127.0.0.1

DB_PORT=3306

DB_DATABASE=spaid-clone

DB_USERNAME=root

DB_PASSWORD=

```

  

Run migrations and seed the database:

  

```bash

php  artisan  migrate:fresh  --seed

```

  

## Mail And 2FA

  

The app uses email verification and a simple email-based 2FA code.

  

For local development, keep mail set to the log driver:

  

```env

MAIL_MAILER=log

```

  

After logging in, the 2FA code is written to:

  

```text

storage/logs/laravel.log

```

  

Open that file and search near the bottom for the latest login code email.

  

## Seeded Test Accounts

  

All seeded users use this password:

  

```text

password

```

  

Admin account:

  

```text

Email: admin@example.com

Password: password

```

  

Patient account:

  

```text

Email: patient@example.com

Password: password

```

  

Seeded doctor accounts:

  

```text

ada.doctor@example.com

noah.doctor@example.com

mira.doctor@example.com

```

  

## Running The App

  

Start the Laravel development server:

  

```bash

php  artisan  serve

```

  

In another terminal, build frontend assets:

  

```bash

npm  run  dev

```

  

Open the app:

  

```text

http://127.0.0.1:8000

```

  

## Admin Panel

  

The Filament admin panel is available at:

  

```text

http://127.0.0.1:8000/admin

```

  

Use the seeded admin account:

  

```text

admin@example.com

password

```

  

Admins can manage:

  

- Users

- Doctors

- Patients

- Doctor sicknesses

- Available timeslots

- Appointments

  

## Patient Flow

  

1. Register or log in.

2. Verify the email address.

3. Enter the 2FA code from `storage/logs/laravel.log`.

4. Select one sickness: `adhd`, `autism`, or `anxiety`.

5. Select whether the patient is medicated.

6. Select whether the patient is already in treatment.

7. View matching doctors.

8. Book up to 2 appointments.

  

## Useful Commands

  

Clear cached framework files:

  

```bash

php  artisan  optimize:clear

```

  

Run tests:

  

```bash

php  artisan  test

```

  

Format code:

  

```bash

vendor/bin/pint

```

  

On Windows PowerShell:

  

```powershell

vendor\bin\pint

```

  

## Notes

  

- If login redirects behave strangely during development, clear browser cookies for `localhost` or `127.0.0.1`.

- If Filament fails because of `ext-intl`, enable the PHP `intl` extension in your active `php.ini`.

- The local 2FA code is not shown on screen. It is intentionally logged through Laravel's mail log driver.
