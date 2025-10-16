# Mission Management System

A Laravel-based mission management system with real-time notifications, built with Filament and Laravel Reverb.

## Features

- 🔐 **Role-based Access Control** - Admin, Leader, and Worker roles
- 🏢 **Venue Management** - Manage venues with capacity and dimensions
- 👥 **User Management** - Assign users to venues and departments
- 📋 **Mission Assignment** - Create and track missions
- 🔔 **Real-time Notifications** - Instant notifications using Laravel Reverb
- 📊 **Dashboard** - Statistics and upcoming missions overview
- ✅ **Mission Workflow** - Pending → In Progress → Completed

## Tech Stack

- **Backend:** Laravel 12
- **Admin Panel:** Filament 3
- **Authentication:** Laravel Breeze with Livewire
- **Real-time:** Laravel Reverb (WebSockets)
- **Permissions:** Spatie Laravel Permission
- **Database:** SQLite (development) / MySQL (production)
- **Frontend:** Alpine.js, Livewire, Tailwind CSS

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+ & NPM
- SQLite or MySQL

## Installation

### 1. Clone the repository
```bash
git clone https://github.com/yourusername/mission-app.git
cd mission-app
```

### 2. Install dependencies
```bash
composer install
npm install
```

### 3. Environment setup
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure database

Edit `.env` file:

**For SQLite (default):**
```env
DB_CONNECTION=sqlite
```

**For MySQL:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=mission_app
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Configure broadcasting

In `.env`, make sure these are set:
```env
BROADCAST_CONNECTION=reverb
QUEUE_CONNECTION=database

REVERB_APP_ID=your-app-id
REVERB_APP_KEY=your-app-key
REVERB_APP_SECRET=your-app-secret
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http

VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"
```

### 6. Run migrations and seeders
```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

This will create:
- Leader and Worker roles
- Database tables

### 7. Create admin user
```bash
php artisan make:filament-user
```

Then assign admin role:
```bash
php artisan tinker
```
```php
use Spatie\Permission\Models\Role;
Role::create(['name' => 'admin']);
\App\Models\User::where('email', 'your-email@example.com')->first()->assignRole('admin');
exit
```

### 8. Build assets
```bash
npm run build
# or for development
npm run dev
```

## Running the Application

You need to run **4 terminals** simultaneously:

### Terminal 1 - Web Server
```bash
php artisan serve
```

### Terminal 2 - WebSocket Server (Reverb)
```bash
php artisan reverb:start
```

### Terminal 3 - Queue Worker
```bash
php artisan queue:work
```

### Terminal 4 - Asset Compilation (development only)
```bash
npm run dev
```

## Access Points

- **Admin Panel:** http://localhost:8000/admin
- **Worker/Leader Dashboard:** http://localhost:8000/

## User Roles

### Admin
- Full access to admin panel at `/admin`
- Manage venues, departments, users, and missions
- Create and assign missions

### Leader
- Access to app panel at `/`
- View all missions at their assigned venue
- Cannot create missions
- Receive notifications for new missions at their venue

### Worker
- Access to app panel at `/`
- View only their assigned missions
- Can start and complete missions
- Receive notifications for assigned missions

## Usage

### Creating a Mission (Admin)

1. Login to `/admin`
2. Go to "Missions" → "Create"
3. Select:
   - Venue
   - Department
   - Worker (filtered by selected department)
   - Description
   - Scheduled date/time
4. Save

The system will automatically:
- Notify the assigned worker
- Notify the leader of the venue
- Display in their dashboards

### Starting a Mission (Worker)

1. Login to `/`
2. Go to "My Missions"
3. Click on a pending mission
4. Click "Start Mission"
5. Status changes to "In Progress"

### Completing a Mission (Worker)

1. Open an in-progress mission
2. Click "End Mission"
3. Status changes to "Completed"

## Database Structure
```
users
├── id
├── name
├── email
├── password
├── venue_id (for leaders)
├── department_id (for workers)
└── timestamps

venues
├── id
├── name
├── description
├── capacity
├── dimensions (length, width, height)
├── image
└── timestamps

departments
├── id
├── name
├── description
└── timestamps

missions
├── id
├── venue_id
├── department_id
├── worker_id
├── description
├── scheduled_at
├── started_at
├── ended_at
├── status (pending/in_progress/completed)
└── timestamps
```

## Development

### Adding new features
```bash
# Create a new Filament resource
php artisan make:filament-resource ModelName --panel=admin

# Create a new notification
php artisan make:notification NotificationName

# Create a new migration
php artisan make:migration create_table_name
```

### Testing notifications
```bash
# Clear old notifications
php artisan tinker
\Illuminate\Notifications\DatabaseNotification::truncate();
exit

# Create test data and watch real-time notifications work
```

## Troubleshooting

### Notifications not appearing
- Ensure all 4 terminals are running
- Check browser console for WebSocket errors
- Verify `.env` Reverb configuration
- Restart queue worker after code changes

### Reverb connection failed
- Check if port 8080 is available
- Verify `REVERB_HOST` and `REVERB_PORT` in `.env`
- Check firewall settings

### Queue not processing
- Make sure `QUEUE_CONNECTION=database` in `.env`
- Run `php artisan queue:table` and `php artisan migrate`
- Restart queue worker

## Production Deployment

### Additional Steps for Production

1. **Set environment to production:**
```env
APP_ENV=production
APP_DEBUG=false
```

2. **Use MySQL instead of SQLite**

3. **Setup Supervisor for queue and Reverb:**
```ini
[program:mission-app-queue]
command=php /path/to/artisan queue:work --sleep=3 --tries=3
user=www-data
autostart=true
autorestart=true

[program:mission-app-reverb]
command=php /path/to/artisan reverb:start
user=www-data
autostart=true
autorestart=true
```

4. **Build assets for production:**
```bash
npm run build
```

5. **Optimize Laravel:**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

6. **Setup SSL for WebSockets**

## Contributing

Pull requests are welcome! For major changes, please open an issue first.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Credits

- Built with [Laravel](https://laravel.com)
- Admin panel powered by [Filament](https://filamentphp.com)
- Real-time notifications via [Laravel Reverb](https://reverb.laravel.com)
- Authentication by [Laravel Breeze](https://laravel.com/docs/starter-kits#breeze)
- Permissions by [Spatie Laravel Permission](https://spatie.be/docs/laravel-permission)

## Support

For issues and questions, please open a GitHub issue.