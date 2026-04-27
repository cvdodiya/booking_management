# Booking Management API

Laravel-based Booking Management System API for hospital workflow with Admin and Doctor roles, treatment management, doctor slots, public slot search, patient bookings, and booking cancellation. This project was built as per the practical task requirements in Laravel 11+. 

## Features

- Admin and Doctor authentication with token-based login. 
- Admin can create doctors. All users created from the create-user API are assigned the doctor role by default. 
- Admin can create, edit, delete, and list treatments. 
- Doctors can manage their availability slots. 
- Patients can view public available slots based on treatment and optionally doctor. 
- Patients can create bookings. 
- Doctors can cancel only their own bookings. 
- Treatment prices are stored in USD, and the Treatment List API also supports optional currency conversion as an extra feature. 

## Tech Stack

- PHP 8.2+
- Laravel 11+
- MySQL
- Laravel Sanctum (for API token authentication)
- Postman
- ExchangeRate-API for optional currency conversion in treatment listing 

## Roles

### Admin
- Login
- Create doctor users
- Manage treatments
- View bookings 

### Doctor
- Login
- Edit own profile name
- Manage own slots
- View own bookings
- Cancel own bookings 

### Public / Patient
- View doctors list
- View treatments list
- View available slots
- Create booking 

## API Modules

- Auth
- Users
- Treatments
- Slots
- Public Slot Search
- Bookings 

## Setup Instructions

### 1. Clone the repository

```bash
git clone <your-github-repo-url>
cd <project-folder>
```

### 2. Install dependencies

```bash
composer install
```

### 3. Copy environment file

```bash
cp .env.example .env
```

### 4. Update `.env`

Set your database credentials in `.env`:

```env
APP_NAME="Booking Management API"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=booking_management
DB_USERNAME=root
DB_PASSWORD=
```

If using the optional currency conversion feature, also set:

```env
EXCHANGE_RATE_API_KEY=your_api_key_here
EXCHANGE_RATE_BASE_URL=https://v6.exchangerate-api.com/v6
```

### 5. Generate app key

```bash
php artisan key:generate
```

### 6. Run migrations and seeders

```bash
php artisan migrate --seed
```

The project includes seeders/factories for at least:
- 1 Admin
- 10 Doctors
- 10 Treatments with doctor connections 

### 7. Run the project

```bash
php artisan serve
```

Server will start at:

```bash
http://127.0.0.1:8000
```

## Default Seeded Credentials

### Admin
```txt
Email: admin@example.com
Password: password
```

### Doctor
```txt
Email: doctor1@example.com
Password: password
```

> Update these values based on your actual seeders if they are different.

## Authentication

This project uses token-based authentication. Login API returns a token and authenticated user data. Protected APIs require Bearer Token in the Authorization header. 

Example header:

```http
Authorization: Bearer your_token_here
Accept: application/json
```

## Main APIs

### Auth
- `POST /api/login`

### Users
- `POST /api/users`
- `PUT /api/users/profile`
- `GET /api/users`

### Treatments
- `POST /api/treatments`
- `PUT /api/treatments/{id}`
- `DELETE /api/treatments/{id}`
- `GET /api/treatments`

### Slots
- `POST /api/slots`
- `GET /api/slots`

### Public Slot Search
- `GET /api/available-slots`

### Bookings
- `POST /api/bookings`
- `GET /api/bookings`
- `PATCH /api/bookings/{id}/cancel` 

## Treatment List Currency Support

As an optional extra-points feature, the Treatment List API supports a `currency` query parameter. If not provided, prices are returned in USD by default. Supported examples include INR, GBP, AED, and SEK. 

Example:

```http
GET /api/treatments?currency=INR
```

Example without currency:

```http
GET /api/treatments
```

## Postman Collection

The Postman collection is included with the submission. It is organized into folders for:

- Auth
- Users
- Treatments
- Slots
- Bookings
- Public Slot Search 

Each request includes:
- proper route setup with variables
- success example
- error/warning example 

## Notes

- Only the APIs listed in the task are implemented, as required. 
- Authentication is required for protected routes. 
- Booking cancellation is soft cancellation and only doctors can cancel their own bookings. 
- Treatment price and duration changes affect only future bookings, not existing ones. 
- Deleted treatments do not remove existing bookings. 

## Submission Includes

- GitHub repository
- Postman collection
- Laravel API source code
- Migrations
- Seeders and factories 

## Author

- Name: Chirag Dodiya
- Email: dodiyachirag09@gmail.com