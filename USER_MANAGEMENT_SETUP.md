# User Management Module

A comprehensive user management system for your Laravel application with full CRUD operations, role-based access control, activity logging, and data export capabilities.

## Features

- ✅ **Complete CRUD Operations** - Create, read, update, and delete users
- ✅ **Role & Permission Management** - Assign roles and manage permissions using Spatie Laravel Permission
- ✅ **User Status Management** - Track user status (active, pending, inactive)
- ✅ **Advanced Search & Filtering** - Search by name/email, filter by role and status
- ✅ **Sorting & Pagination** - Sort by name, status, and creation date with pagination
- ✅ **Bulk Actions** - Delete, assign roles, and update status for multiple users
- ✅ **Activity Logging** - Track all user actions (create, update, delete)
- ✅ **CSV Export** - Export filtered users to CSV format
- ✅ **User Profile View** - Detailed user information with role/permission overview
- ✅ **Permission-based Access Control** - Fine-grained access control for all operations

## Installation & Setup

### 1. Run Migrations

Run the new migrations to add the required tables:

```bash
php artisan migrate
```

The migration will add:
- `status` column to the users table (enum: active, pending, inactive)
- `activity_logs` table for tracking user actions

### 2. Publish Permissions (Optional)

If you need to configure permissions in your admin panel, you can publish them in the database seeder:

```bash
php artisan tinker
```

Then create the necessary permissions:

```php
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

// Create permissions
Permission::firstOrCreate(['name' => 'view users']);
Permission::firstOrCreate(['name' => 'create users']);
Permission::firstOrCreate(['name' => 'edit users']);
Permission::firstOrCreate(['name' => 'delete users']);
Permission::firstOrCreate(['name' => 'manage users']);

// Create admin role and assign permissions
$adminRole = Role::firstOrCreate(['name' => 'admin']);
$adminRole->givePermissionTo(['view users', 'create users', 'edit users', 'delete users', 'manage users']);

// Assign admin role to a user (if you have a user with ID 1)
// User::find(1)->assignRole('admin');
```

Or run the provided seeder if you have one set up.

## Usage

### Accessing the User Management Module

Navigate to `/users` in your application. You'll see:

1. **User List** - All users with filters, search, and sorting
2. **Create User** - Link to create new users
3. **User Details** - Click on a user to see full profile including roles and activity log

### Available Routes

| Route | Method | Permission | Description |
|-------|--------|-----------|-------------|
| `/users` | GET | `view users` | List all users with filters |
| `/users/create` | GET | `create users` | Show create user form |
| `/users` | POST | `create users` | Store new user |
| `/users/{user}` | GET | `view users` | Show user profile & details |
| `/users/{user}/edit` | GET | `edit users` | Show edit form |
| `/users/{user}` | PATCH | `edit users` | Update user |
| `/users/{user}` | DELETE | `delete users` | Delete user |
| `/users/bulk-delete` | POST | `delete users` | Delete multiple users |
| `/users/bulk-assign-role` | POST | `manage users` | Assign role to multiple users |
| `/users/bulk-update-status` | POST | `manage users` | Update status for multiple users |
| `/users/export` | GET | `view users` | Export filtered users as CSV |

### Features Explained

#### Search & Filter
- **Search Box**: Search users by name or email
- **Role Filter**: Filter users by assigned role
- **Status Filter**: Filter by user status (active, pending, inactive)
- **Sort**: Click column headers to sort by name, status, or creation date

#### Bulk Actions
At the bottom of the user list, you can:
- **Update Status**: Select users and change their status in bulk
- **Assign Role**: Select users and assign the same role to all
- **Delete Users**: Select users and delete them (with confirmation)

#### User Profile
View detailed user information including:
- User basic info (name, email, status, verification status)
- Assigned roles
- Direct permissions
- Activity log showing all actions performed on the user

#### Activity Logging
The module automatically logs all user-related actions:
- User creation
- User updates
- User deletion

View the activity log on the user's profile page to see who performed each action and when.

#### CSV Export
Click the "Export" button with optional filters applied to get a CSV file containing:
- User name
- Email address
- Status
- Assigned roles
- Creation date

## File Structure

```
app/
  Http/
    Controllers/
      UserController.php          # Main user management controller
    Requests/
      StoreUserRequest.php        # Validation for creating users
      UpdateUserRequest.php       # Validation for updating users
  Models/
    User.php                      # Updated User model with relations
    ActivityLog.php               # Activity log model
  Services/
    ActivityLogger.php            # Activity logging service
database/
  migrations/
    *_add_status_to_users_table.php          # Add status column
    *_create_activity_logs_table.php         # Create activity logs table
resources/
  views/
    users/
      index.blade.php             # User list with filters
      create.blade.php            # Create user form
      edit.blade.php              # Edit user form
      show.blade.php              # User profile/details view
routes/
  web.php                         # User management routes (added)
```

## Security & Best Practices

1. **Permission-based Access Control** - All routes are protected with specific permissions
2. **Form Request Validation** - All input is validated using dedicated request classes
3. **Password Security** - Passwords are validated and hashed
4. **Activity Logging** - All actions are logged for audit trails
5. **CSRF Protection** - All forms include CSRF token protection
6. **Mass Assignment Protection** - Only certain fields are fillable

## Customization

### Modifying Permissions

Edit the permission checks in `routes/web.php` if you need different permission names:

```php
Route::middleware('can:your-permission-name')->group(function () {
    // routes
});
```

### Modifying User Serialization

Add/remove fields from the User model's fillable array:

```php
#[Fillable(['name', 'email', 'password', 'status', 'custom_field'])]
```

### Adding Custom Status Values

Update the status enum in the migration or add values to the options array in your views.

### Customizing Activity Log

Edit `app/Services/ActivityLogger.php` to add custom logging behavior or properties.

## Troubleshooting

### Permissions Not Working
- Ensure you've run the migrations: `php artisan migrate`
- Verify permissions exist in the database: `php artisan tinker` then `Spatie\Permission\Models\Permission::all()`
- Check that the user has the required role assigned

### Activity Log Not Recording
- Ensure the `activity_logs` table exists: `php artisan migrate`
- Check that `auth()->user()` returns a valid user in the UserController

### CSV Export Shows Invalid Columns
- Update the export view in UserController to match your needs
- Ensure all referenced columns exist on the User model

## Performance Optimization

- Activity logs are limited to 20 entries per user in the detail view
- User list uses pagination (15 per page)
- Database queries use eager loading (`->load()`) to avoid N+1 problems
- Indexes are added to activity_logs table for faster queries

## Future Enhancements

Consider adding:
- User import from CSV
- Two-factor authentication
- User deactivation without deletion
- Permission templates
- More detailed activity with change tracking
- Email notifications on user actions
- User groups/departments
