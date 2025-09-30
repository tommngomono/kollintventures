# Kollint Ventures Website Setup Instructions

## Overview
This is a complete Laravel-based website for Kollint Ventures, inspired by Y Combinator's design but tailored for the African market. The platform includes entrepreneur portals, investor dashboards, and the Aidia Talks platform.

## Features Implemented
- ✅ Multi-role authentication (Entrepreneur, Investor, Speaker, Admin)
- ✅ Entrepreneur application system with relaxed acceptance criteria
- ✅ Investor dashboard with portfolio management
- ✅ Aidia Talks platform for educational events
- ✅ Y Combinator-inspired clean UI design
- ✅ African market focus with local considerations
- ✅ Responsive design for mobile users
- ✅ Complete database schema with relationships

## Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL/MariaDB
- Node.js and npm (for asset compilation)

## Installation Steps

### 1. Environment Configuration
Copy the provided `.env.kollint` file to `.env`:
```bash
cp .env.kollint .env
```

### 2. Generate Application Key
```bash
php artisan key:generate
```

### 3. Database Setup
Create a MySQL database named `kollintv` and update your `.env` file with the correct database credentials:
```
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=kollintv
DB_USERNAME=root
DB_PASSWORD="tho380#M"
```

### 4. Install Dependencies
```bash
composer install
npm install
```

### 5. Run Database Migrations
```bash
php artisan migrate
```

### 6. Create Storage Link
```bash
php artisan storage:link
```

### 7. Compile Assets (Optional)
```bash
npm run dev
# or for production
npm run build
```

### 8. Start the Development Server
```bash
php artisan serve
```

The website will be available at `http://localhost:8000`

## Default User Roles

### Creating Admin User
After running migrations, you can create an admin user via tinker:
```bash
php artisan tinker
```

Then run:
```php
$admin = \App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@kollintventures.com',
    'password' => bcrypt('password'),
    'role' => 'admin',
    'country' => 'Kenya',
    'is_active' => true,
]);
```

## Website Structure

### Public Pages
- **Homepage** (`/`) - Main landing page with company overview
- **About** (`/about`) - Company mission, vision, and team
- **Programs** (`/programs`) - Detailed program information
- **Portfolio** (`/portfolio`) - Showcase of supported companies
- **Contact** (`/contact`) - Contact form and information
- **Aidia Talks** (`/aidia-talks`) - Educational events listing

### Authentication
- **Login** (`/login`) - User authentication
- **Register** (`/register`) - New user registration with role selection

### Entrepreneur Portal (`/entrepreneur/`)
- **Dashboard** - Application status and progress tracking
- **Application** - Submit and manage startup applications
- **Profile** - Update personal information

### Investor Portal (`/investor/`)
- **Dashboard** - Investment overview and opportunities
- **Opportunities** - Browse available startups
- **Portfolio** - Manage investments and interests
- **Profile** - Update investor information

### Aidia Talks Platform
- **Talk Listings** - Browse upcoming and past talks
- **Talk Details** - Individual talk pages with registration
- **Registration System** - Event registration and management

## Key Features

### 1. Relaxed Application Process
Unlike Y Combinator's 1% acceptance rate, Kollint Ventures focuses on:
- Promising ideas with committed entrepreneurs
- Accessible application criteria
- Support for various stages (idea to revenue)
- African market focus

### 2. Multi-Role System
- **Entrepreneurs**: Apply for programs, track progress
- **Investors**: Browse opportunities, manage portfolio
- **Speakers**: Manage Aidia Talks (future feature)
- **Admins**: Manage applications and platform

### 3. Aidia Talks Platform
- Educational events for students and entrepreneurs
- Expert speakers sharing real-world insights
- Registration and attendance tracking
- Virtual, in-person, and hybrid event support

### 4. African Market Focus
- Local payment integration ready (M-Pesa, etc.)
- Multi-language support structure
- African country selection in registration
- Local success stories and case studies

## Email Configuration
The platform is configured to use the provided SMTP settings:
```
MAIL_MAILER=smtp
MAIL_HOST=lim114.truehost.cloud
MAIL_PORT=465
MAIL_USERNAME=admin@seroxideentertainment.co.ke
MAIL_PASSWORD="P@ssw0d!"
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=admin@seroxideentertainment.co.ke
MAIL_FROM_NAME="Kollint Ventures"
```

## Database Schema

### Main Tables
- `users` - All platform users with role-based access
- `applications` - Entrepreneur applications with detailed information
- `companies` - Accepted companies in the portfolio
- `aidia_talks` - Educational events and talks
- `talk_registrations` - Event registration tracking
- `investments` - Investment records and tracking
- `investor_interests` - Investor interest in companies
- `resources` - Educational resources and materials
- `notifications` - System notifications

## Customization

### Styling
The website uses inline CSS with CSS custom properties for easy theming:
```css
:root {
    --primary-orange: #E07A5F;
    --dark-gray: #333;
    --light-gray: #666;
    --border-gray: #e5e5e5;
    --bg-light: #f9f9f9;
}
```

### Adding New Features
The modular structure makes it easy to add new features:
1. Create new migrations for database changes
2. Add new routes in `routes/web.php`
3. Create controllers in `app/Http/Controllers/`
4. Add Blade templates in `resources/views/`

## Security Features
- Role-based access control
- CSRF protection on all forms
- Input validation and sanitization
- Secure password hashing
- Email verification ready

## Future Enhancements
- Payment integration for program fees
- Advanced analytics dashboard
- Mobile app API endpoints
- Multi-language support
- Advanced search and filtering
- Notification system
- File upload for applications
- Video streaming for talks

## Support
For technical support or questions about the platform, contact the development team or refer to the Laravel documentation for framework-specific issues.

## License
This project is proprietary to Kollint Ventures Ltd.
