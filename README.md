# Pythogorax Car Dealer

A car dealership website built with Laravel 12.

- **Customers** browse brands and models, book a car viewing, book a service (after-sales) appointment, and send messages through the contact form.
- **Admins** add, edit and delete brands, categories and car models, and see every booking and message in one place.

This guide covers installing the app, logging in for the first time, and using each feature as a customer and as an admin.

![Pythogorax Car Dealer home page](docs/homepage.png)

---

## Contents

1. [Requirements](#1-requirements)
2. [Installation](#2-installation)
3. [First login](#3-first-login)
4. [Customer walkthrough](#4-customer-walkthrough)
5. [Admin walkthrough](#5-admin-walkthrough)
6. [Form rules at a glance](#6-form-rules-at-a-glance)
7. [Page map](#7-page-map)
8. [Managing accounts and data](#8-managing-accounts-and-data)
9. [Using MySQL instead of SQLite](#9-using-mysql-instead-of-sqlite)
10. [Running the tests](#10-running-the-tests)
11. [Troubleshooting](#11-troubleshooting)
12. [Project structure](#12-project-structure)

---

## 1. Requirements

| Tool | Version | Check with |
|------|---------|------------|
| PHP | 8.2 or newer, with the `pdo_sqlite` extension | `php -v` |
| Composer | any recent version | `composer -V` |

You don't need Node.js or npm. The CSS and JavaScript are already in `public/`, so there is no frontend build step.

Car and brand pictures load from external image links, so you need an internet connection to see them.

---

## 2. Installation

Run these commands from the project folder.

**macOS, Linux or Git Bash:**

```bash
composer install                 # 1. install PHP dependencies
cp .env.example .env             # 2. create your config file
php artisan key:generate         # 3. generate the app's encryption key
touch database/database.sqlite   # 4. create the empty SQLite database file
php artisan migrate --seed       # 5. create the tables and load sample data
php artisan serve                # 6. start the server
```

**Windows PowerShell:**

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item database\database.sqlite -ItemType File
php artisan migrate --seed
php artisan serve
```

Then open **http://127.0.0.1:8000** in your browser.

To stop the server, press `Ctrl + C` in the terminal. To start it again later, you only need to run `php artisan serve`.

### What `--seed` loads

- 4 brands (Toyota, Nissan, Ferrari, Ford), each with 4 categories
- 2 car models under **Toyota → Supra** (the A/T and M/T versions)
- 2 user accounts, listed in the next section

---

## 3. First login

The seed creates two accounts. Both use the password `password`.

| Email | Role | What they can do |
|-------|------|------------------|
| `test@example.com` | user | Browse cars, book car viewings and service appointments |
| `admin@example.com` | admin | Everything above, plus manage the inventory and see all bookings and messages |

> ⚠️ These accounts are for local development only. Never seed them on a public server.

To log in, click **Login/Sign Up** in the top menu. Once you're logged in, the header shows *"Welcome, &lt;name&gt;!"* and the menu shows **Logout**.

The menu changes with your role:

| Visitor | Logged-in user | Admin |
|---------|----------------|-------|
| Home, About Us, Cars, Contact Us, Login/Sign Up | Home, About Us, Cars, **After Sales**, Contact Us, Logout | Home, About Us, Cars, **Update Car Inventory**, **View Appointment**, Contact Us, Logout |

---

## 4. Customer walkthrough

### 4.1 Create an account

1. Click **Login/Sign Up**, then **New user? Sign up**.
2. Fill in your name, email and password (twice).
3. Submit the form. You're sent back to the login page with the message *"Account created. Please log in."*
4. Log in with your new email and password.

Password rules: at least 8 characters, with upper- and lowercase letters, a number and a symbol (for example `Garage#2026`).

Name rules: letters, numbers and spaces only.

### 4.2 Browse cars

1. Click **Cars** in the menu.
2. Use the brand buttons at the top (TOYOTA, NISSAN, …) to jump to that brand's section.
3. Click a category card (for example **Supra**) to open its detail page. The page shows the category's picture, brochure link and the models in it.

You don't need an account to browse.

### 4.3 Book a car viewing

1. Open a category's detail page (see 4.2).
2. Next to the model you want, click **Book for Car View**.
   - If you aren't logged in, you're asked to log in first.
3. Enter your name, email, date and time.
   - The date must be **tomorrow or later**.
4. Submit the form. You return to the category page with the message *"Car view booking created successfully!"*

### 4.4 Book a service appointment (After Sales)

1. Log in, then click **After Sales** in the menu.
2. Enter your name, email, date, time and a short description of the service you need (up to 500 characters).
   - The date must be **tomorrow or later**.
3. Submit the form. You see *"Appointment booked successfully!"*

### 4.5 Send a message

1. Click **Contact Us** in the menu, or scroll to the bottom of any page.
2. Enter your full name, email, phone number and message.
3. Submit the form. You see *"Message sent successfully!"*

You don't need an account to send a message. To limit spam, each visitor can send at most 5 messages per minute.

---

## 5. Admin walkthrough

Log in as `admin@example.com`. If you're logged in as any other user, the admin pages return **403 Forbidden**.

### How the inventory is organised

```
Brand            e.g. TOYOTA          → name, description, brand image
 └─ Category     e.g. Supra           → image, brochure link
     └─ Model    e.g. Toyota Supra A/T → name, up to 3 description lines
```

Customers see brands and categories on the **Cars** page, and models on each category's detail page.

### 5.1 Add a brand

1. Click **Update Car Inventory**, then **Create New Brand**.
2. Enter:
   - **Brand name.** It's saved in UPPERCASE automatically and must be unique.
   - **Description.**
   - **Image URL.** A full `http://` or `https://` link to a picture. The app doesn't support file uploads.
3. Submit the form. The new brand appears in the brand list.

### 5.2 Add a car model

1. Click **Update Car Inventory**, then click **Update** next to a brand.
2. Click **Create New Car** at the bottom of the table.
3. Choose a **Category**:
   - **An existing category.** Fill in just the model fields.
   - **New category.** Also enter the category name, a brochure link and an image link.
4. Enter the **model name** (it must be unique within its category) and at least one description line. Lines 2 and 3 are optional.
5. Submit the form. You return to the brand's inventory table.

### 5.3 Edit a car model

1. In a brand's inventory table, click **Edit** next to the model.
2. You can change:
   - the model name and descriptions
   - the category the model belongs to (only categories of the **same brand** are allowed)
   - the brochure link and image link
3. Submit the form.

> **Note:** The brochure and image belong to the *category*, not to the model. Changing them updates every model in that category. If you also move the model to another category, the change applies to the model's **original** category, and the target category keeps its own media.

### 5.4 Delete items

Each delete button asks you to confirm before it deletes anything.

| You delete… | What else is removed |
|-------------|----------------------|
| A brand | All of its categories and models |
| A category | All of its models |
| A model | Only the model. Car-viewing bookings for it are **kept**, so you don't lose customer records. |

### 5.5 View bookings and messages

Click **View Appointment**. The page has three tables:

1. **Maintenance Appointment List.** After Sales bookings, newest date first.
2. **Car Viewing Appointments.** Car view bookings and the model each one is for, newest date first.
3. **Contact Messages.** Messages from the contact form, newest first.

---

## 6. Form rules at a glance

If a form is rejected, the error appears above the form and the values you typed are kept.

| Form | Rules |
|------|-------|
| Register | Name: letters, numbers and spaces only. Email: valid and not already registered. Password: 8+ characters with upper and lowercase letters, a number and a symbol, typed twice. |
| Login | After 5 wrong passwords, that email is locked for 60 seconds on that computer. |
| Car viewing / After Sales | Date must be after today. Time in `HH:MM` format. After Sales description: up to 500 characters. |
| Contact | Phone: up to 20 characters. Message: up to 2000 characters. Max 5 sends per minute. |
| Brand | Unique name (saved in uppercase). Image must be an `http(s)` URL. |
| Car model | Name unique within its category. First description required. Brochure and image must be `http(s)` URLs. |

Text fields that don't list a limit accept up to 191 characters.

---

## 7. Page map

| URL | Page | Who can open it |
|-----|------|-----------------|
| `/` | Home | Everyone |
| `/aboutUsPage` | About Us | Everyone |
| `/viewCarPage` | All cars, grouped by brand | Everyone |
| `/carDetailPage/{category}` | Category detail and its models | Everyone |
| `/loginPage` | Login | Logged-out visitors |
| `/loginPage/reg` | Register | Logged-out visitors |
| `/bookCarPage/{model}` | Book a car viewing | Logged-in users |
| `/afterSalesPage` | Book a service appointment | Logged-in users |
| `/updateCarPage` | Brand list (inventory) | Admins |
| `/updateCarPage/{brand}` | A brand's categories and models | Admins |
| `/createBrandFormPage` | New brand form | Admins |
| `/createCarFormPage/{brand}` | New car form | Admins |
| `/updateCarFormPage/{model}` | Edit car form | Admins |
| `/viewAppointmentPage` | All bookings and messages | Admins |

The full route list is in [routes/web.php](routes/web.php).

---

## 8. Managing accounts and data

### Make a user an admin

New sign-ups are always regular users. To promote an account, open Tinker:

```bash
php artisan tinker
```

and run:

```php
App\Models\User::where('email', 'someone@example.com')->update(['role' => 'admin']);
```

To turn an admin back into a regular user, run the same command with `'user'`. Type `exit` to leave Tinker.

### Reset the database to the sample data

```bash
php artisan migrate:fresh --seed
```

> ⚠️ This **deletes everything**: accounts, bookings, messages and any cars you added. It then reloads the sample data.

### Change the site name

Set `APP_NAME` in `.env`.

---

## 9. Using MySQL instead of SQLite

SQLite works out of the box. To use MySQL instead:

1. Create an empty database, for example `cardealer`.
2. In `.env`, replace `DB_CONNECTION=sqlite` with:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cardealer
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Run `php artisan migrate --seed`.

---

## 10. Running the tests

```bash
php artisan test
```

The tests use a separate in-memory SQLite database, so they never touch your real data. They cover page access, role checks, bookings, the contact form, inventory create, edit and delete, registration, and the login lockout. They live in [tests/Feature/CarDealerTest.php](tests/Feature/CarDealerTest.php).

---

## 11. Troubleshooting

| Problem | Fix |
|---------|-----|
| `No application encryption key has been specified` | Run `php artisan key:generate`. |
| `Database file at path [...database.sqlite] does not exist` | Create the file (step 4 of [Installation](#2-installation)), then run `php artisan migrate --seed`. |
| `could not find driver` | Enable the `pdo_sqlite` extension in your `php.ini` (for MySQL, enable `pdo_mysql`). |
| `no such table: ...` | Run `php artisan migrate --seed`. |
| Car or brand pictures don't show | The pictures are external links. Check your internet connection, or edit the item and use a different image URL. |
| **403 Forbidden** on an admin page | You aren't logged in as an admin. See [Make a user an admin](#make-a-user-an-admin). |
| **419 Page Expired** when you submit a form | Your session timed out. Refresh the page and submit again. |
| *"Too many login attempts"* | Wait the number of seconds shown, then try again. |
| *"The date field must be a date after today"* | Bookings must be for tomorrow or later. |
| Port 8000 already in use | Run `php artisan serve --port=8080` and open http://127.0.0.1:8080. |
| You changed `.env` and nothing happened | Run `php artisan config:clear`. |

---

## 12. Project structure

```
app/
  Http/Controllers/   CarController (inventory, browsing), CarViewController (car viewings),
                      AppointmentController (service bookings, admin overview),
                      ContactController, LoginController, RegisterController
  Models/             Brand, CarCategory, CarModel, CarView, Appointment, Contact, User
  Providers/          AppServiceProvider: defines the "update-car" admin permission
database/
  migrations/         Table definitions
  seeders/            Sample brands, cars and accounts
public/               CSS, JS and images (served as-is, no build step)
resources/views/      Blade pages; layouts/ has the header and footer, partials/ has shared form pieces
routes/web.php        Every URL and who can access it
tests/Feature/        Feature tests
```
