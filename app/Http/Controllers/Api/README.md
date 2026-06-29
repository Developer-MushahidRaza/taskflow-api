# TaskFlow API - Laravel REST API Project

TaskFlow API is a Laravel-based REST API project for task management. It includes user authentication, protected API routes, task CRUD operations, validation, search, filters, pagination, and JSON responses.

## Features

* User registration API
* User login API
* User logout API
* Logged-in user profile API
* Laravel Sanctum token authentication
* Protected task routes
* Create task
* Get all tasks
* Get single task
* Update task
* Delete task
* Search tasks by title or description
* Filter tasks by status
* Filter tasks by priority
* Filter tasks by due date
* Pagination support
* JSON API responses
* User-wise task access security

## Tech Stack

* PHP
* Laravel
* MySQL
* Laravel Sanctum
* Eloquent ORM
* Postman

## API Endpoints

### Authentication

| Method | Endpoint        | Description                          |
| ------ | --------------- | ------------------------------------ |
| POST   | `/api/register` | Register a new user                  |
| POST   | `/api/login`    | Login user and generate API token    |
| GET    | `/api/user`     | Get authenticated user details       |
| POST   | `/api/logout`   | Logout user and delete current token |

### Tasks

| Method | Endpoint          | Description                     |
| ------ | ----------------- | ------------------------------- |
| GET    | `/api/tasks`      | Get all tasks of logged-in user |
| POST   | `/api/tasks`      | Create a new task               |
| GET    | `/api/tasks/{id}` | Get a single task               |
| PUT    | `/api/tasks/{id}` | Update a task                   |
| DELETE | `/api/tasks/{id}` | Delete a task                   |

## Task Filters

You can filter tasks using query parameters:

```http
GET /api/tasks?search=meeting
GET /api/tasks?status=pending
GET /api/tasks?priority=high
GET /api/tasks?due_date=2026-06-30
GET /api/tasks?per_page=5
```

## Authentication

This project uses Laravel Sanctum for API token authentication.

After login or registration, copy the generated token and send it in Postman using the Authorization header:

```http
Authorization: Bearer YOUR_TOKEN_HERE
```

## Sample Request Body

### Register

```json
{
  "name": "Mushahid Raza",
  "email": "mushahid@example.com",
  "password": "123456"
}
```

### Login

```json
{
  "email": "mushahid@example.com",
  "password": "123456"
}
```

### Create Task

```json
{
  "title": "Complete Laravel API project",
  "description": "Build authentication, CRUD APIs, filters and pagination",
  "status": "pending",
  "priority": "high",
  "due_date": "2026-06-30"
}
```

### Update Task

```json
{
  "title": "Update Laravel API project",
  "description": "Improve validation and API documentation",
  "status": "in_progress",
  "priority": "medium",
  "due_date": "2026-07-05"
}
```

## Sample Success Response

```json
{
  "status": true,
  "message": "Task created successfully",
  "task": {
    "user_id": 1,
    "title": "Complete Laravel API project",
    "description": "Build authentication, CRUD APIs, filters and pagination",
    "status": "pending",
    "priority": "high",
    "due_date": "2026-06-30"
  }
}
```

## Sample Error Response

```json
{
  "status": false,
  "message": "Task not found"
}
```

## Setup Instructions

1. Clone the repository:

```bash
git clone YOUR_REPOSITORY_LINK
```

2. Go to the project folder:

```bash
cd taskflow-api
```

3. Install PHP dependencies:

```bash
composer install
```

4. Copy `.env.example` to `.env`:

```bash
copy .env.example .env
```

5. Generate application key:

```bash
php artisan key:generate
```

6. Configure your database in the `.env` file:

```env
DB_DATABASE=taskflow_api
DB_USERNAME=root
DB_PASSWORD=
```

7. Run migrations:

```bash
php artisan migrate
```

8. Start the Laravel development server:

```bash
php artisan serve
```

9. Test the API in Postman:

```http
http://127.0.0.1:8000/api/register
http://127.0.0.1:8000/api/login
http://127.0.0.1:8000/api/tasks
```

## Project Status

Core API features are completed. API documentation, Postman collection, and advanced features are being improved.

## Future Improvements

* Add task categories
* Add advanced date range filters
* Add role-based access control
* Add API resource classes
* Add Postman collection file
* Add automated tests

## Author

Mushahid Raza
Backend Developer | Laravel Developer
