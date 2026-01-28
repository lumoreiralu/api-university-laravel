University Management API 🎓
This is a RESTful API built with Laravel 11 for managing university courses and degrees. It features a secure authentication system using Laravel Sanctum.

🚀 Features
Full CRUD for Courses and Degrees (Create, Read, Update, Delete).

Relationship Management: Each Course belongs to a specific Degree.

Secure Authentication: Protected routes using Bearer Tokens.

JSON Responses: Standardized API communication.

🛠️ Tech Stack
Backend: PHP 8.2 & Laravel 11

Database: MySQL (via XAMPP)

Tools: Postman for API testing.

📋 API Endpoints

Public Routes
Method, Endpoint,           Description
GET,    /api/degrees,       List all degrees
GET,    /api/courses,       List all courses with their degrees
GET,    /api/degrees/{id},  Degree/id detail
GET,    /api/courses/{id},  Course/id detail
POST,   /api/login,         Authenticate and get a token

Protected Routes (Requires Token)
Method,     Endpoint,           Description
POST,       /api/courses,       Create a new course
PUT,        /api/courses/{id},  Update course details
DELETE,     /api/courses/{id},  Remove a course

🔧 Installation & Setup
Clone the repository:
git clone https://github.com/lumoreiralu/api-university-laravel.git

Install dependencies:
composer install

Configure Environment: Rename .env.example to .env and set your database credentials.

Generate App Key:
php artisan key:generate

Run Migrations:
php artisan migrate

Start the server:
php artisan serve

e.g GET /api/courses/

![Postman Test Results](screenshots/postman-results.png)

API Testing & Documentation" This screenshot demonstrates a successful GET request to the /api/courses endpoint. The response returns a JSON object containing all available courses, including nested relationship data from the 'Degrees' table, ensuring data integrity and efficient backend communication.