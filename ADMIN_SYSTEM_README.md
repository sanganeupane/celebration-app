# Admin Authentication & CRUD System Documentation

## Overview

This is a complete admin authentication and management system built for Laravel. It includes login, registration, admin dashboard, and full CRUD functionality for managing admin users.

## Features

### Authentication
- **Admin Login** - Secure login with email and password
- **Admin Register** - Create new admin account
- **Admin Logout** - Secure logout functionality
- **Session Management** - Automatic session handling with CSRF protection
- **Auth Middleware** - Protected routes with custom admin guard

### Admin Management (CRUD)
- **Create** - Add new admin accounts with email validation
- **Read** - View all admins with pagination
- **Update** - Edit admin information and password
- **Delete** - Remove admin accounts (with safety checks)
- **Toggle Status** - Activate/Deactivate admin accounts
- **Profile Management** - Admin can update their own profile

### Security Features
- Password hashing with Laravel's built-in encryption
- CSRF token protection
- Email uniqueness validation
- Middleware authentication check
- Admin status verification
- Prevent self-deletion
- Prevent deletion of last admin

## Installation Steps

### 1. Run Migrations

```bash
php artisan migrate
```

This will create the `admins` table with the following columns:
- id
- name
- email (unique)
- password (hashed)
- phone (nullable)
- status (boolean, default: true)
- remember_token
- timestamps (created_at, updated_at)

### 2. Seed Sample Data (Optional)

```bash
php artisan db:seed --class=AdminSeeder
```

This creates 3 test admin accounts:
- **Super Admin** - admin@example.com / password123
- **Admin User** - user@example.com / password123
- **Inactive Admin** - inactive@example.com / password123

### 3. Clear Cache (Important)

```bash
php artisan config:cache
php artisan route:cache
```

## File Structure

```
app/
├── Models/
│   └── Admin.php                          # Admin model
├── Http/
│   ├── Controllers/
│   │   └── AdminController.php            # All admin logic
│   └── Middleware/
│       └── IsAdmin.php                    # Auth middleware
config/
└── auth.php                               # Updated with admin guard

database/
├── migrations/
│   └── 2024_04_15_000000_create_admins_table.php
└── seeders/
    └── AdminSeeder.php

resources/views/admin/
├── layout.blade.php                       # Main layout
├── auth_layout.blade.php                  # Auth layout
├── login.blade.php                        # Login form
├── register.blade.php                     # Registration form
├── dashboard.blade.php                    # Dashboard
├── list.blade.php                         # Admin list
├── create.blade.php                       # Create admin form
├── edit.blade.php                         # Edit admin form
└── profile.blade.php                      # User profile

routes/
└── web.php                                # Updated with admin routes
```

## Routes

### Authentication Routes (Guest Only)
- `GET /admin/login` - Show login form
- `POST /admin/login` - Handle login
- `GET /admin/register` - Show registration form
- `POST /admin/register` - Handle registration

### Protected Routes (Authenticated Admin Only)
- `GET /admin/dashboard` - Admin dashboard
- `POST /admin/logout` - Logout

### Profile Routes
- `GET /admin/profile` - View profile
- `PUT /admin/profile` - Update profile

### Admin CRUD Routes
- `GET /admin/list` - List all admins (paginated)
- `GET /admin/create` - Show create form
- `POST /admin/store` - Store new admin
- `GET /admin/{admin}/edit` - Show edit form
- `PUT /admin/{admin}` - Update admin
- `PUT /admin/{admin}/password` - Update admin password
- `DELETE /admin/{admin}` - Delete admin
- `PATCH /admin/{admin}/toggle-status` - Toggle admin status

## Controller Methods

### AdminController

```php
// Authentication
showLoginForm()        // GET /admin/login
login()               // POST /admin/login
showRegisterForm()     // GET /admin/register
register()            // POST /admin/register
logout()              // POST /admin/logout

// Dashboard & Profile
dashboard()           // GET /admin/dashboard
profile()             // GET /admin/profile
updateProfile()       // PUT /admin/profile

// CRUD Operations
index()               // GET /admin/list - List all admins
create()              // GET /admin/create - Show create form
store()               // POST /admin/store - Store new admin
edit()                // GET /admin/{admin}/edit - Show edit form
update()              // PUT /admin/{admin} - Update admin info
updatePassword()      // PUT /admin/{admin}/password - Update password
destroy()             // DELETE /admin/{admin} - Delete admin
toggleStatus()        // PATCH /admin/{admin}/toggle-status - Toggle status
```

## Authentication Usage

### Check if User is Authenticated

```php
if (Auth::guard('admin')->check()) {
    // Admin is logged in
}
```

### Get Current Admin

```php
$admin = Auth::guard('admin')->user();
echo $admin->name;  // Super Admin
```

### Protect Routes with Middleware

The middleware is already set up in `web.php`. All admin routes use the `admin` middleware which:
1. Checks if user is authenticated with admin guard
2. Verifies admin status is active (true)
3. Redirects to login if not authenticated

## Validation Rules

### Login
- Email: required, valid email
- Password: required, string

### Registration & Create
- Name: required, string, max 255 characters
- Email: required, valid email, unique in admins table
- Password: required, minimum 8 characters, confirmed
- Phone: optional, string, max 20 characters

### Update Profile
- Name: required, string, max 255 characters
- Email: required, valid email, unique (except own record)
- Phone: optional, string, max 20 characters

### Update Password
- Password: required, minimum 8 characters, confirmed

## Views

All views are responsive and use Bootstrap 5 with custom styling.

### Auth Views
- `login.blade.php` - Clean login form
- `register.blade.php` - Registration form
- `auth_layout.blade.php` - Auth template

### Dashboard Views
- `layout.blade.php` - Main layout with sidebar navigation
- `dashboard.blade.php` - Dashboard with stats
- `list.blade.php` - Admin list with pagination
- `create.blade.php` - Create admin form
- `edit.blade.php` - Edit admin form
- `profile.blade.php` - User profile

## Security Best Practices

1. **Passwords** - Always hashed using Laravel's Hash class
2. **CSRF Protection** - All forms have CSRF tokens
3. **Authorization** - Middleware ensures only authenticated admins access protected routes
4. **Validation** - Server-side validation on all inputs
5. **Email Uniqueness** - Prevents duplicate admin accounts
6. **Status Check** - Only active admins can login
7. **Self-Deletion Prevention** - Admin cannot delete their own account
8. **Last Admin Protection** - Cannot delete the last admin

## Example Usage

### Login an Admin
```php
Route::post('/admin/login', function () {
    $credentials = [
        'email' => 'admin@example.com',
        'password' => 'password123'
    ];
    
    if (Auth::guard('admin')->attempt($credentials)) {
        return redirect('/admin/dashboard');
    }
});
```

### Create Admin Programmatically
```php
$admin = Admin::create([
    'name' => 'New Admin',
    'email' => 'newadmin@example.com',
    'password' => Hash::make('secure_password'),
    'phone' => '+1 (555) 555-5555',
    'status' => true,
]);
```

### Check Admin Status in Middleware
```php
if (Auth::guard('admin')->check() && Auth::guard('admin')->user()->status) {
    // Admin is logged in and active
}
```

## Customization

### Change Admin Guard Name
Edit `config/auth.php` and replace `'admin'` with your preferred guard name throughout the application.

### Modify Table Name
In `Admin` model, change:
```php
protected $table = 'admins'; // Change this
```

### Add More Fields
1. Create a migration to add columns to admins table
2. Add the field to the Admin model's `$fillable` array
3. Update forms and views to include the new field

### Styling
All styles are in the layout files. Modify the `<style>` blocks in:
- `layout.blade.php` - Main dashboard styling
- `auth_layout.blade.php` - Login/Register styling

## Troubleshooting

### "Unauthorized access!" error
- Make sure the admin status is set to `true` in the database
- Verify the admin guard is correctly configured in `config/auth.php`
- Check that middleware is registered in `app/Http/Kernel.php`

### "Incorrect credentials" on login
- Verify email exists in database
- Check password is correct
- Make sure admin status is active

### Routes not found
- Run `php artisan route:cache` and `php artisan config:cache`
- Verify routes are correctly defined in `routes/web.php`

### Database errors on migration
- Make sure database connection is correct in `.env`
- Run `php artisan migrate --fresh` to reset (careful in production!)

## API Response Examples

### Successful Login
```
Redirects to /admin/dashboard
Session contains admin user data
```

### Failed Login
```
Redirects back to /admin/login
Error message: "The provided credentials do not match our records."
```

### Create Admin Success
```
Redirects to /admin/list
Success message: "Admin created successfully!"
```

### Validation Error
```
Redirects back to form
Shows validation error messages
Old input values are preserved
```

## Database Schema

```sql
CREATE TABLE admins (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    status BOOLEAN DEFAULT 1,
    remember_token VARCHAR(100),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

## Notes

- The first admin account must be created through the registration page or seeder
- All passwords are automatically hashed on save
- Admin can only manage their profile, not their own deletion
- Deleted admins cannot be recovered (implement soft deletes if needed)
- All routes are protected with the admin middleware
- CSRF tokens are required for state-changing operations (POST, PUT, DELETE, PATCH)

## Support

For issues or questions, refer to the Laravel documentation:
- Authentication: https://laravel.com/docs/authentication
- Authorization: https://laravel.com/docs/authorization
- Middleware: https://laravel.com/docs/middleware
