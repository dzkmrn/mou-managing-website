# MOU Managing Website

A comprehensive Laravel-based web application for managing Memorandums of Understanding (MOUs) between institutions. This system facilitates tracking of audiensis (meetings), riset potensial (potential research collaborations), legalitas agreements, and satisfaction surveys.

<p align="center">
<a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a>
</p>

## 🚀 Features

- **User Management**: Role-based access control with authentication
- **Audiensi Tracking**: Manage meetings and appointments with institutions
- **Riset Potensial**: Track potential research collaborations
- **Legalitas Management**: Handle MOU agreements and documentation
- **Survey System**: Collect satisfaction feedback from partners
- **Grup Koordinasi**: Organize coordination groups for collaborations
- **Contact Management**: Maintain institutional contact information

## 🛠️ Tech Stack

- **Framework**: Laravel 11
- **Database**: SQLite (default), supports MySQL/PostgreSQL
- **Authentication**: Laravel Sanctum
- **Authorization**: Spatie Laravel Permission
- **Frontend**: Blade templates with Bootstrap
- **Storage**: Local filesystem (configurable for cloud storage)

## 📋 Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js and npm
- SQLite (or MySQL/PostgreSQL)

## ⚡ Quick Installation

1. **Clone the repository**:
   ```bash
   git clone <your-repo-url>
   cd mou-managing-website
   ```

2. **Install PHP dependencies**:
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies**:
   ```bash
   npm install
   ```

4. **Setup environment**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database**:
   Update `.env` file with your database settings:
   ```env
   DB_CONNECTION=sqlite
   DB_DATABASE=/absolute/path/to/database.sqlite
   ```

6. **Run migrations and seeders**:
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. **Start development server**:
   ```bash
   php artisan serve
   ```

8. **Access the application**:
   Open `http://localhost:8000` in your browser

## 🗄️ Database Structure

### Key Tables:
- `users` - User accounts with role-based permissions
- `audiensis` - Meeting records and appointments
- `riset_potensials` - Potential research collaborations
- `legalitas_moupks` - MOU agreement documents
- `legalitas_ia` - Institutional agreement records
- `grup_koordinasis` - Coordination groups
- `kontaks` - Contact information
- `satisfaction_surveys` - Feedback surveys

## 👥 Default Users

The seeder creates default users with different roles:

- **Super Admin**: Full system access
- **Admin**: Administrative privileges
- **User**: Basic access permissions

## 🔐 Authentication & Authorization

- Uses Laravel Sanctum for API authentication
- Implements Spatie Laravel Permission for role management
- Middleware protection for sensitive routes
- Password hashing with bcrypt

## 📊 Seeded Data

The database seeder includes:
- 4 Riset Potensial records
- 4 Audiensi records
- Multiple user accounts with different roles
- Grup Koordinasi data
- Contact information

## 🚦 Development Commands

```bash
# Run migrations
php artisan migrate

# Run seeders
php artisan db:seed

# Start development server
php artisan serve

# Run tests
php artisan test

# Clear cache
php artisan optimize:clear
```

## 📁 Project Structure

```
mou-managing-website/
├── app/
│   ├── Models/          # Eloquent models
│   ├── Http/Controllers/# Application controllers
│   ├── Policies/        # Authorization policies
│   └── Providers/       # Service providers
├── database/
│   ├── migrations/      # Database migrations
│   ├── seeders/         # Data seeders
│   └── factories/       # Model factories
├── resources/
│   ├── views/           # Blade templates
│   └── js/              # JavaScript assets
├── routes/
│   ├── web.php          # Web routes
│   ├── api.php          # API routes
│   └── console.php      # Artisan commands
└── config/              # Configuration files
```

## 🔧 Configuration

Key configuration files:
- `.env` - Environment variables
- `config/database.php` - Database settings
- `config/auth.php` - Authentication settings
- `config/permission.php` - Role permissions

## 🧪 Testing

Run the test suite with:
```bash
php artisan test
```

## 📈 Production Deployment

1. Set environment to production:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   ```

2. Optimize application:
   ```bash
   php artisan optimize
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

3. Ensure proper file permissions
4. Configure web server (Nginx/Apache)
5. Set up SSL certificate
6. Configure database backups

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Write tests for new features
5. Submit a pull request

## 📄 License

This project is proprietary software. All rights reserved.

## 🆘 Support

For support and questions:
- Check the Laravel documentation
- Review the application logs in `storage/logs/`
- Ensure all migrations have been run successfully

## 🔄 Version Information

- Laravel Framework: 11.x
- PHP: 8.2+
- Database: SQLite 3.x

---

**Note**: This application is designed for managing institutional collaborations and MOUs. Ensure proper data privacy measures are implemented for production use.


## CRED

## 🔐 Admin Login Credentials:
### Program Officer (Admin) Account:
- Email: programofficer@gmail.com
- Password: programofficerbcf12345
- Username: programofficerbcf
### Mitra (Partner) Account:
- Email: mitrabcf@gmail.com
- Password: mitrabcf12345
- Username: mitrabcf