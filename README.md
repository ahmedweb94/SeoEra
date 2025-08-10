# SEO Era Task - Laravel API Project

A comprehensive Laravel API project with JWT authentication, posts management, and admin functionality.

## Features

- **JWT Authentication**: Secure API authentication using JWT tokens
- **User Management**: User registration and login with mobile number and password
- **Posts System**: CRUD operations for posts with validation
- **Database Migrations & Seeders**: Automated database setup
- **Custom Artisan Commands**: Easy project installation
- **API Documentation**: Complete Postman collection
- **Laravel Telescope**: Comprehensive logging and debugging

## Requirements

- PHP >= 8.1
- Composer
- MySQL/PostgreSQL
- Laravel 10.x

## Installation

### 1. Clone the Repository

```bash
git clone <your-repository-url>
cd seoEraTask
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Setup

Copy the environment file and configure your database:

```bash
cp .env.example .env
```

Update the `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=seo_era_task
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Install Project (Automated Setup)

Use the custom artisan command to automatically set up the project:

```bash
php artisan install:project "SEO Era Task"
```

This command will:
- Run all database migrations
- Seed the database with sample data
- Generate JWT secret key
- Set up the complete project structure

### 6. Alternative Manual Setup

If you prefer manual setup:

```bash
# Run migrations
php artisan migrate:fresh

# Seed the database
php artisan db:seed

# Generate JWT secret
php artisan jwt:secret
```

## Database Structure

### Users Table
- `id` - Primary key
- `username` - Unique username
- `email` - Unique email address
- `mobile` - Unique mobile number
- `password` - Hashed password
- `email_verified_at` - Email verification timestamp
- `created_at` - Creation timestamp
- `updated_at` - Update timestamp

### Posts Table
- `id` - Primary key
- `title` - Post title
- `description` - Post description (max 2KB)
- `contact_phone` - Contact phone number
- `user_id` - Foreign key to users table
- `created_at` - Creation timestamp
- `updated_at` - Update timestamp

## API Endpoints

### Authentication

| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| POST | `/api/register` | Register new user | No |
| POST | `/api/login` | Login with mobile & password | No |
| POST | `/api/logout` | Logout user | Yes |
| POST | `/api/refresh` | Refresh JWT token | Yes |
| GET | `/api/me` | Get user profile | Yes |

### Posts

| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| GET | `/api/posts` | Get all posts (paginated) | Yes |
| POST | `/api/posts` | Create new post | Yes |
| GET | `/api/posts/{id}` | Get specific post | Yes |
| PUT | `/api/posts/{id}` | Update post | Yes |
| DELETE | `/api/posts/{id}` | Delete post | Yes |
| GET | `/api/my-posts` | Get user's posts | Yes |

## API Usage Examples

### 1. Register a New User

```bash
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "username": "testuser",
    "email": "test@example.com",
    "mobile": "1234567890",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

### 2. Login

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{
    "mobile": "1234567890",
    "password": "password123"
  }'
```

### 3. Create a Post

```bash
curl -X POST http://localhost:8000/api/posts \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Sample Post",
    "description": "This is a sample post description.",
    "contact_phone": "1234567890"
  }'
```

### 4. Get All Posts

```bash
curl -X GET http://localhost:8000/api/posts \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

## Validation Rules

### User Registration
- `username`: Required, unique, max 255 characters
- `email`: Required, valid email, unique, max 255 characters
- `mobile`: Required, unique, max 20 characters
- `password`: Required, min 6 characters, confirmed

### Post Creation/Update
- `title`: Required, max 255 characters
- `description`: Required, max 2048 characters (2KB)
- `contact_phone`: Required, max 20 characters

## Sample Data

The seeder creates the following sample data:

### Users
- **Admin**: admin@example.com / 1234567890
- **John Doe**: john@example.com / 9876543210
- **Jane Smith**: jane@example.com / 5555555555

All users have the password: `password123`

### Posts
- Sample posts with titles, descriptions, and contact information

## Testing

### Using Postman

1. Import the `SEO_Era_Task_API.postman_collection.json` file
2. Set the `base_url` variable to your local server (e.g., `http://localhost:8000`)
3. Use the collection to test all API endpoints

### Manual Testing

1. Start your Laravel development server:
   ```bash
   php artisan serve
   ```

2. Test the endpoints using curl or any API testing tool

## Laravel Telescope

Laravel Telescope is configured to log all actions and errors. Access the Telescope dashboard at:

```
http://localhost:8000/telescope
```

## Security Features

- JWT token-based authentication
- Password hashing using Laravel's built-in hashing
- Input validation and sanitization
- User authorization for post operations
- Rate limiting (can be configured)

## File Structure

```
seoEraTask/
├── app/
│   ├── Console/Commands/
│   │   └── InstallProject.php
│   ├── Http/Controllers/
│   │   ├── AuthController.php
│   │   └── PostController.php
│   └── Models/
│       ├── User.php
│       └── Post.php
├── database/
│   ├── migrations/
│   │   ├── create_users_table.php
│   │   └── create_posts_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── UserSeeder.php
│       └── PostSeeder.php
├── routes/
│   └── api.php
├── config/
│   ├── auth.php
│   └── jwt.php
├── SEO_Era_Task_API.postman_collection.json
└── README.md
```

## Troubleshooting

### Common Issues

1. **JWT Secret Not Set**
   ```bash
   php artisan jwt:secret
   ```

2. **Database Connection Issues**
   - Check your `.env` file configuration
   - Ensure your database server is running
   - Verify database credentials

3. **Migration Errors**
   ```bash
   php artisan migrate:fresh
   ```

4. **Permission Issues**
   - Ensure storage and bootstrap/cache directories are writable
   ```bash
   chmod -R 775 storage bootstrap/cache
   ```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For support and questions, please contact the development team or create an issue in the repository.
