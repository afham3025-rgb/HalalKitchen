# HalalKitchen: A Halal Recipe Sharing Web Application

**BIIT 2305 Web Application Development | Group Project (Part 2: Final Report)**
Kulliyyah of Information and Communication Technology (KICT), International Islamic University Malaysia (IIUM) | Semester 1, 2026/2027

## Group Information

| Item | Details |
|---|---|
| Group name | GOAT |
| Section | [Section] |
| Project title | HalalKitchen: A Halal Recipe Sharing Web Application |

| No. | Name | Matric No. | Main responsibility |
|---|---|---|---|
| 1 | AMAR AFHAM BIN AHMAD MUKRAM | 2426713 | Authentication, user roles and the Admin module |
| 2 | MUHAMMAD DHIA EDZREE SHAH BIN AZALISHAH | 2429477 | Recipe CRUD, search/filter and media (image and video) |
| 3 | KARIM MD ABRAR | 2410597 | Reviews, favourites, layout/design, home page and database seeding |

---

## 1. Introduction

HalalKitchen is a web application where users can share, discover and save halal recipes. Recipes are submitted by members with a halal declaration and are checked by an administrator before they are published, so visitors can trust the content. The system is built with the Laravel framework using the Model-View-Controller (MVC) architecture, Blade templates, Eloquent models and a MySQL database.

## 2. Objectives

1. To develop a Laravel MVC web application that lets users share and browse halal recipes.
2. To apply Laravel routes, controllers, Eloquent models and Blade views to build complete CRUD operations.
3. To provide secure authentication with role-based access control for members and admins.
4. To keep the content Shariah-compliant through a halal declaration and admin approval.
5. To give users an engaging experience through images, video, ratings, favourites and a responsive layout.

## 3. Features

### Guest (not logged in)
- Browse the home page with a hero carousel, category chips, latest recipes and top-rated recipes
- Search recipes by title, description or ingredient, filter by category, sort by newest / top rated / quickest, with pagination
- View recipe details (ingredients, steps, YouTube video, reviews and average rating)
- Read the About, Contact and Halal Guidelines pages
- Register and log in

### Member (logged in)
- Submit a recipe with title, category, description, ingredients, steps, preparation time, servings, photo upload (with live preview), optional YouTube link and a **halal declaration** (required)
- Edit and delete own recipes. Editing sends the recipe back to *pending* for another halal check
- "My Recipes" page showing the status of each recipe (pending / approved / rejected)
- Rate (1-5 stars) and review other members' recipes (one review per recipe, can be updated or deleted)
- Add or remove favourites with an AJAX heart button (no page reload) and view the "Favourites" page
- Update profile (name, email, profile photo, password)

### Admin
- Dashboard with statistics (total recipes, pending, members, reviews), pending recipes list and recipes-per-category chart
- Approve or reject recipes after checking halal compliance, and delete recipes or reviews
- Manage categories (create, edit, delete; a category that still has recipes cannot be deleted)
- Manage users (change role between member and admin, delete users)
- Recipes posted by an admin are published immediately

## 4. Technologies Used

| Component | Technology |
|---|---|
| Framework | Laravel (PHP 8.2+), MVC, Artisan, migrations, seeders |
| Templating | Blade (layout, partials, components) |
| Database / ORM | MySQL with Eloquent relationships (hasMany, belongsTo, belongsToMany) |
| Authentication | Laravel UI (Bootstrap auth scaffolding) + custom `AdminMiddleware` for role control |
| Front-end | HTML, CSS, Bootstrap 5, Bootstrap Icons, JavaScript (fetch API) |
| Version control | Git and GitHub |

## 5. System Design

### 5.1 Entity Relationship Diagram

![ERD](docs/erd.png)

| Table | Main columns |
|---|---|
| users | id, name, email, password, role (admin/member), avatar, timestamps |
| categories | id, name, description, timestamps |
| recipes | id, user_id (FK), category_id (FK), title, description, ingredients, steps, prep_time_minutes, servings, image_path, video_url, halal_declared, status (pending/approved/rejected), timestamps |
| reviews | id, user_id (FK), recipe_id (FK), rating (1-5), comment, timestamps. A user can review a recipe only once (unique pair) |
| favourites | id, user_id (FK), recipe_id (FK), created_at. A user can favourite a recipe only once (unique pair) |

Relationships: a user has many recipes and reviews; a category has many recipes; a recipe has many reviews; users and recipes are many-to-many through `favourites`.

### 5.2 Sequence Diagram

![Sequence diagram](docs/sequence-diagram.png)

### 5.3 Mock-up and Screenshots

[ADD SCREENSHOTS OF THE FINAL SYSTEM HERE, for example:]
- Home page: `docs/screenshots/home.png`
- Recipe list with search and filters: `docs/screenshots/recipes.png`
- Recipe detail with video and reviews: `docs/screenshots/detail.png`
- Add recipe form: `docs/screenshots/create.png`
- Admin dashboard and pending recipes: `docs/screenshots/admin.png`

## 6. MVC Structure

```
app/
  Http/
    Controllers/
      HomeController.php            Home, About, Contact, Halal Guidelines
      RecipeController.php          Recipe CRUD, search, filter, sort, My Recipes
      ReviewController.php          Create/update and delete reviews
      FavouriteController.php       Favourites list and AJAX toggle
      ProfileController.php         Edit profile
      Auth/                         Login, Register, Reset password (Laravel UI)
      Admin/
        AdminDashboardController.php
        RecipeApprovalController.php   Approve / reject / list recipes
        CategoryController.php         Category CRUD
        UserController.php             Roles and user deletion
    Middleware/AdminMiddleware.php  Blocks non-admins with 403
  Models/  User, Category, Recipe, Review
database/
  migrations/   users (role, avatar), categories, recipes, reviews, favourites
  seeders/DatabaseSeeder.php   Demo users, categories, recipes, reviews, favourites
resources/views/
  layouts/app.blade.php        Navbar, flash messages, footer, JavaScript
  partials/                    recipe-card, stars, flash
  pages/                       home, about, contact, guidelines
  recipes/                     index, show, create, edit, _form, mine
  favourites/  profile/  auth/ (Laravel UI)
  admin/                       dashboard, recipes, categories, users
routes/web.php                 All routes
public/css/halalkitchen.css    Theme (black, white and green)
```

## 7. Routes

| Method | URL | Route name | Controller@action | Access |
|---|---|---|---|---|
| GET | / | home | HomeController@index | Public |
| GET | /about, /contact, /halal-guidelines | about, contact, guidelines | HomeController | Public |
| GET | /recipes | recipes.index | RecipeController@index | Public |
| GET | /recipes/{recipe} | recipes.show | RecipeController@show | Public (approved); owner/admin only if pending or rejected |
| GET/POST | /login, /register, POST /logout | login, register, logout | Auth controllers | Guest / logged in |
| GET | /recipes/create | recipes.create | RecipeController@create | Logged in |
| POST | /recipes | recipes.store | RecipeController@store | Logged in |
| GET | /recipes/{recipe}/edit | recipes.edit | RecipeController@edit | Owner or admin |
| PUT | /recipes/{recipe} | recipes.update | RecipeController@update | Owner or admin |
| DELETE | /recipes/{recipe} | recipes.destroy | RecipeController@destroy | Owner or admin |
| GET | /my-recipes | recipes.mine | RecipeController@mine | Logged in |
| POST | /recipes/{recipe}/reviews | reviews.store | ReviewController@store | Logged in |
| DELETE | /reviews/{review} | reviews.destroy | ReviewController@destroy | Review owner or admin |
| GET | /favourites | favourites.index | FavouriteController@index | Logged in |
| POST | /recipes/{recipe}/favourite | favourites.toggle | FavouriteController@toggle | Logged in |
| GET/PUT | /profile | profile.edit / profile.update | ProfileController | Logged in |
| GET | /admin | admin.dashboard | AdminDashboardController@index | Admin |
| GET | /admin/recipes, /admin/recipes/pending | admin.recipes.index / pending | RecipeApprovalController | Admin |
| PATCH | /admin/recipes/{recipe}/approve, /reject | admin.recipes.approve / reject | RecipeApprovalController | Admin |
| GET/POST/PUT/DELETE | /admin/categories ... | admin.categories.* | Admin\CategoryController | Admin |
| GET | /admin/users | admin.users.index | Admin\UserController@index | Admin |
| PATCH/DELETE | /admin/users/{user}/role, /admin/users/{user} | admin.users.role / destroy | Admin\UserController | Admin |

## 8. How the Project Meets the Requirements

| Criteria | Where to find it |
|---|---|
| Routes | `routes/web.php`: public, authenticated and admin route groups with route names, route model binding and middleware |
| Controllers | `app/Http/Controllers`: one controller per feature, request validation, authorisation checks |
| Views | `resources/views`: Blade layout, partials and pages for every feature |
| Models | `app/Models` and `database/migrations`: Eloquent relationships (one-to-many and many-to-many) |
| User authentication | Register / login / logout / password reset, password hashing, `auth` middleware, role-based `AdminMiddleware`, owner-or-admin checks |
| Use of media | Recipe photo upload with live preview, YouTube video embed, hero carousel, star ratings, AJAX favourite button, icons |
| Design / colour scheme / layout | Black, white and green theme, Bootstrap 5 responsive grid, consistent navbar and footer, card layouts |
| Navigation / links | Navbar with dropdowns, breadcrumbs, footer links, category chips, pagination, role-based menus |

## 9. Installation Guide

Requirements: PHP 8.2+, Composer, MySQL (XAMPP or Laragon) and Git.

```bash
git clone [GITHUB-REPO-URL]
cd [PROJECT-FOLDER]
composer install
cp .env.example .env
php artisan key:generate
```

Create an empty MySQL database named `halalkitchen`, then set these values in `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=halalkitchen
DB_USERNAME=root
DB_PASSWORD=
```

Then run:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open http://127.0.0.1:8000 in your browser.

### Demo accounts (password for all: `password`)

| Role | Email |
|---|---|
| Admin | admin@halalkitchen.test |
| Member | aisyah@halalkitchen.test |
| Member | hana@halalkitchen.test |
| Member | ali@halalkitchen.test |

## 10. Shariah Compliance

- Authors must tick a halal declaration every time they save a recipe.
- New and edited recipes are *pending* and are only visible to the author and admins until an admin approves them.
- Admins reject any recipe containing pork, alcohol or other non-halal items.
- A Halal Guidelines page explains what is allowed and not allowed.

## 11. Task Division

| Member | Models and migrations | Controllers and routes | Views |
|---|---|---|---|
| 1. Amar Afham bin Ahmad Mukram (2426713) | User (role, avatar) | Authentication (Laravel UI), `AdminMiddleware`, `ProfileController`, all `Admin\*` controllers, auth/admin/profile routes | `admin/*`, `profile/edit`, login and register pages |
| 2. [Member 2] | Category, Recipe | `RecipeController` (CRUD, search, filter, sort, image upload, YouTube embed), recipe routes | `recipes/*` (index, show, create, edit, form, mine) |
| 3. [Member 3] | Review, favourites table | `ReviewController`, `FavouriteController`, `HomeController`, `DatabaseSeeder` | `layouts/app`, `partials/*`, `pages/*`, `favourites/index`, `public/css/halalkitchen.css`, README |

## 12. Limitations and Future Improvements

- Password reset emails need a mail server to be configured in `.env` (not set up in this project).
- Recipe images are stored on the local disk (`storage/app/public`).
- Possible future features: email verification, recipe reporting by users, recipe tags, shopping list and a nutrition information section.

## 13. References

- Laravel. (2026). Laravel documentation. https://laravel.com/docs
- Laravel. (2026). Eloquent: Relationships. https://laravel.com/docs/eloquent-relationships
- Laravel. (2026). Laravel UI. https://github.com/laravel/ui
- Bootstrap. (2026). Bootstrap documentation. https://getbootstrap.com/docs
- Department of Standards Malaysia. (2019). MS 1500:2019 Halal food: General requirements (Third revision).
- Jabatan Kemajuan Islam Malaysia (JAKIM). Malaysia Halal Portal. https://www.halal.gov.my
- BIIT 2305 Web Application Development assessment handouts, International Islamic University Malaysia.
