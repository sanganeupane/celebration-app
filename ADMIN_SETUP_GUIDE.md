# Admin System Setup Guide

## Quick Start

Follow these steps to get the admin system up and running:

### Step 1: Run Migrations

Open your terminal and run:

```bash
php artisan migrate
```

This creates the `admins` table in your database.

### Step 2: Seed Test Data (Optional but Recommended)

To create test admin accounts:

```bash
php artisan db:seed --class=AdminSeeder
```

**Test Credentials:**
- Email: `admin@example.com`
- Password: `password123`

### Step 3: Clear Cache

```bash
php artisan config:cache
php artisan route:cache
```

### Step 4: Start Your Server

```bash
php artisan serve
```

Or use your Apache/XAMPP setup.

### Step 5: Access Admin Panel

Visit: `http://localhost:8000/admin/login` (or your local domain)

## Admin Routes

### Authentication Pages
- **Login**: `http://localhost:8000/admin/login`
- **Register**: `http://localhost:8000/admin/register`

### Protected Pages (After Login)
- **Dashboard**: `http://localhost:8000/admin/dashboard`
- **Manage Admins**: `http://localhost:8000/admin/list`
- **Create Admin**: `http://localhost:8000/admin/create`
- **Edit Admin**: `http://localhost:8000/admin/{admin_id}/edit`
- **My Profile**: `http://localhost:8000/admin/profile`

## File Checklist

All these files have been created:

```
✓ app/Models/Admin.php
✓ app/Http/Controllers/AdminController.php
✓ app/Http/Middleware/IsAdmin.php
✓ config/auth.php (Updated)
✓ database/migrations/2024_04_15_000000_create_admins_table.php
✓ database/seeders/AdminSeeder.php
✓ routes/web.php (Updated)
✓ app/Http/Kernel.php (Updated)
✓ resources/views/admin/layout.blade.php
✓ resources/views/admin/auth_layout.blade.php
✓ resources/views/admin/login.blade.php
✓ resources/views/admin/register.blade.php
✓ resources/views/admin/dashboard.blade.php
✓ resources/views/admin/list.blade.php
✓ resources/views/admin/create.blade.php
✓ resources/views/admin/edit.blade.php
✓ resources/views/admin/profile.blade.php
✓ ADMIN_SYSTEM_README.md (Documentation)
✓ ADMIN_SETUP_GUIDE.md (This file)
```

## Features Implemented

### Authentication ✓
- Login with email/password
- Registration (new admin account)
- Logout
- Session management
- Automatic redirect based on auth status

### Admin CRUD ✓
- **Create**: Add new admin accounts
- **Read**: View all admins with pagination
- **Update**: Edit admin information
- **Update Password**: Change admin password
- **Delete**: Remove admin (with safety checks)
- **Toggle Status**: Activate/Deactivate admins

### Admin Dashboard ✓
- Welcome message
- Statistics (total admins, active admins)
- Quick links
- Account information display
- System information

### Admin Profile ✓
- View own profile
- Update profile information
- Account details and history

### Security ✓
- Password hashing
- CSRF protection
- Email validation & uniqueness
- Auth middleware
- Status verification
- Prevent self-deletion
- Prevent deletion of last admin

## Common Tasks

### Create a New Admin

1. Go to: `http://localhost:8000/admin/list`
2. Click "Add New Admin" button
3. Fill in the form:
   - Full Name
   - Email
   - Phone (optional)
   - Password (min 8 characters)
   - Confirm Password
   - Check "Active" if you want them to login immediately
4. Click "Create Admin"

### Edit an Admin

1. Go to: `http://localhost:8000/admin/list`
2. Click "Edit" button for the admin
3. Modify the information
4. Optionally update the password
5. Click "Update Information" or "Update Password"

### Delete an Admin

1. Go to: `http://localhost:8000/admin/list`
2. Find the admin to delete
3. Click "Delete" button
4. Confirm deletion

**Note:** You cannot delete yourself or the last admin in the system.

### View Dashboard Statistics

1. After login, you're on the dashboard
2. View total admins and active admins
3. See your account information
4. Access quick links to manage admins

### Change Admin Password

1. Go to: `http://localhost:8000/admin/list`
2. Click "Edit" on the admin
3. Scroll to "Change Password" section
4. Enter new password and confirm
5. Click "Update Password"

### Deactivate an Admin

1. Go to: `http://localhost:8000/admin/list`
2. Click "Edit" on the admin
3. Uncheck "Active" checkbox
4. Click "Update Information"

Inactive admins cannot login.

## Customization

### Change Login Route

Edit `routes/web.php`:
```php
// Change /admin/login to /management/login or anything else
Route::prefix('admin')->name('admin.')->group(function () {
    // routes here
});
```

### Add More Admin Fields

1. Create a migration:
```bash
php artisan make:migration add_fields_to_admins_table
```

2. Update the migration file to add columns
3. Run: `php artisan migrate`
4. Update the form views to include the new fields

### Customize Styling

Edit the style sections in:
- `resources/views/admin/layout.blade.php` - Dashboard styling
- `resources/views/admin/auth_layout.blade.php` - Login/Register styling

### Change Password Requirements

Edit `app/Http/Controllers/AdminController.php`:
```php
'password' => 'required|string|min:8|confirmed', // Change min:8 to min:12 etc
```

## Database Structure

The `admins` table has:
- `id` - Primary key
- `name` - Admin's full name
- `email` - Unique email address
- `password` - Hashed password
- `phone` - Optional phone number
- `status` - Boolean (true = active, false = inactive)
- `remember_token` - Session token
- `created_at` - Account creation time
- `updated_at` - Last update time

## Troubleshooting

### Error: "No query results found"
- Run migrations: `php artisan migrate`
- Check database connection in `.env`

### Error: "Class 'App\Models\Admin' not found"
- Clear cache: `php artisan config:cache`
- Regenerate autoload: `composer dump-autoload`

### Error: "Route not found"
- Clear route cache: `php artisan route:cache`
- Verify routes in `routes/web.php`

### Login not working
- Verify credentials in database
- Check admin status (should be 1/true)
- Verify email is correct

### Cannot see admin panel styling
- Clear browser cache (Ctrl+F5)
- Make sure Bootstrap CDN is accessible
- Check browser console for CSS errors

### Password hashing not working
- Verify Admin model has password casting: `'password' => 'hashed'`
- Ensure using `Hash::make()` when creating passwords

## Next Steps

1. **Customize** - Modify styling and add your branding
2. **Add Roles** - Create roles and permissions system
3. **Add Logging** - Log all admin actions
4. **Add 2FA** - Implement two-factor authentication
5. **Add Email Verification** - Verify admin emails
6. **Add Admin Audit Trail** - Track who changed what

## Additional Resources

- Laravel Documentation: https://laravel.com/docs
- Bootstrap Documentation: https://getbootstrap.com/docs
- Laravel Authentication: https://laravel.com/docs/authentication
- Laravel Authorization: https://laravel.com/docs/authorization

## Support

If you encounter any issues:
1. Check the error message carefully
2. Review the ADMIN_SYSTEM_README.md for detailed documentation
3. Check database connection in `.env`
4. Ensure all files are in correct directories
5. Clear cache and cookies

---

**Created:** April 15, 2024
**Version:** 1.0
**Framework:** Laravel 11.x
**PHP:** 8.0+
