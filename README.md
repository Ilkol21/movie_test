🚀 Movie Catalog (Laravel 12)
This is a test project—a simple movie catalog website built on Laravel 12.

The project includes:

Client-side: A homepage with a movie catalog (with pagination) and a detailed page for individual movies.

Admin Panel: Full CRUD (Create, Read, Update, Delete) functionality for "Movies," "Persons," and "Tags" modules.

🔧 Key Technologies
Backend: PHP 8.2 / Laravel 12

Frontend: Vite + Bootstrap 5 (via npm)

Database: MySQL

Authentication: Laravel Breeze (Blade + Alpine)

Key Packages:

spatie/laravel-medialibrary (for handling uploads of posters, photos, and screenshots)

spatie/laravel-translatable (for multilingual fields like title and description)

mcamara/laravel-localization (for URL localization, e.g., /uk/ and /en/)

Architecture: Service-Repository Pattern

⚙️ Installation and Setup
1. Clone the Repository
Bash

git clone [your-repository-url]
cd movie-app
2. Backend Setup (Composer & .env)
Install all PHP dependencies:

Bash

composer install
Copy the environment settings file. On Linux/macOS:

Bash

cp .env.example .env
Generate a unique application key:

Bash

php artisan key:generate
3. Database Setup
Create a new database in your MySQL client (e.g., movie_test).

Open the .env file and enter your database connection details:

Фрагмент коду

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=movie_test
DB_USERNAME=root
DB_PASSWORD=password 
Very Important: Set the correct URL for the project in your .env file. This is required for images to display correctly.

Фрагмент коду

APP_URL=http://127.0.0.1:8000
Clear the config cache for Laravel to recognize the new settings:

Bash

php artisan config:clear
4. Migrations and File Storage
Publish the migration for the media table (from the spatie/laravel-medialibrary package):

Bash

php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" --tag="migrations"
Run the migrations to create all tables (including users, movies, persons, tags, and media):

Bash

php artisan migrate
Create the symbolic link so that uploaded files (images) are visible in the browser:

Bash

php artisan storage:link
5. Frontend Setup (NPM)
Install all JavaScript dependencies (including Bootstrap):

Bash

npm install
🖥️ Running the Project
To run the project, you must have two terminal processes running simultaneously in two separate tabs.

Terminal 1: Backend (Laravel)
Bash

php artisan serve
(Keep this tab running. The server will be available at http://127.0.0.1:8000)

Terminal 2: Frontend (Vite)
Bash

npm run dev
(This command compiles your CSS and JavaScript (including Bootstrap) on the fly. Do not close this tab.)

🧑‍💻 How to Use
Accessing the Admin Panel
This project does not have a role system. Any registered user is automatically considered an admin.

Go to the registration page: http://127.0.0.1:8000/register

Create an account.

You will be automatically redirected to the admin panel at: http://127.0.0.1:8000/admin/movies

Main URLs
Homepage (Client): http://127.0.0.1:8000/

Admin Panel: http://127.0.0.1:8000/admin (Requires login)

Screenshots:
<img width="1411" height="798" alt="Screenshot at 2025-11-03 22-14-52" src="https://github.com/user-attachments/assets/4d76ddfa-d26c-4671-b324-57e0d5675962" />
<img width="1400" height="814" alt="Screenshot at 2025-11-03 22-14-37" src="https://github.com/user-attachments/assets/a47b25b8-2afd-4bf9-bc1f-fad5b239bffa" />
<img width="889" height="815" alt="Screenshot at 2025-11-03 22-14-16" src="https://github.com/user-attachments/assets/40e08351-7d20-4fe3-9f88-1e6ce7244f0f" />
<img width="794" height="820" alt="Screenshot at 2025-11-03 22-13-53" src="https://github.com/user-attachments/assets/fa7ac713-110b-46e7-a966-457e2e66a6d1" />
Admin:
<img width="1919" height="901" alt="Screenshot at 2025-11-03 21-59-36" src="https://github.com/user-attachments/assets/7aca9153-d8f3-452e-b46d-d4837d1c2003" />
<img width="1919" height="903" alt="Screenshot at 2025-11-03 21-59-48" src="https://github.com/user-attachments/assets/996699f6-d505-495f-9ede-4a399c3fab81" />
<img width="1918" height="898" alt="Screenshot at 2025-11-03 21-59-59" src="https://github.com/user-attachments/assets/effa9994-7a99-4cb3-92a3-481496f2fc48" />

