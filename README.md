# Personal Blog

A clean and simple personal blog platform where only authenticated users can create and publish blog posts. Perfect for individuals who want to share their thoughts, stories, and experiences with the world.

## Features

- ✅ **Personal Blog Focus**: Only authenticated users can create posts
- ✅ **No Public Registration**: Registration is disabled - only login available
- ✅ **AI-Powered Writing**: Enhance your writing with AI assistance
- ✅ **Professional Templates**: Beautiful templates for different post types
- ✅ **Simple Analytics**: Track views and engagement
- ✅ **SEO Optimization**: Built-in SEO tools
- ✅ **Rich Media Support**: Featured images, galleries, and attachments
- ✅ **Customizable Branding**: Full control over colors, logo, and content
- ✅ **Responsive Design**: Works beautifully on all devices

## Requirements

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL/MariaDB
- Laravel 12.x

**OR**

- Docker & Docker Compose (for Docker installation)
  - Works with both `docker compose` (plugin) and `docker-compose` (standalone)

## Installation

1. Clone or navigate to the project directory:
```bash
cd personal-bloger
```

2. Install PHP dependencies:
```bash
composer install
```

3. Install Node dependencies:
```bash
npm install
```

4. Copy environment file:
```bash
cp .env.example .env
```

5. Generate application key:
```bash
php artisan key:generate
```

6. Configure your `.env` file with database credentials and AI API keys:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=personal_blog
DB_USERNAME=your_username
DB_PASSWORD=your_password

# AI Settings (optional)
GEMINI_API_KEY=your_gemini_key
OPENAI_API_KEY=your_openai_key
```

7. Run migrations and seeders:
```bash
php artisan migrate:fresh --seed
```

This will create:
- Branding settings (Personal Blog)
- Admin user (admin@personalblog.com / password)
- Sample blog posts

8. Build assets:
```bash
npm run build
```

9. Start the development server:
```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## Docker Installation (Alternative)

For easier setup with MySQL and automatic database backups included, you can use Docker:

1. **Copy environment file**:
```bash
cp .env.example .env
```

2. **Update `.env` file** for Docker:
```env
APP_URL=https://antecht.com
APP_ENV=production
APP_DEBUG=false

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=personal_blog
DB_USERNAME=laravel
DB_PASSWORD=password

HTTP_PORT=80
HTTPS_PORT=443
CERTBOT_EMAIL=admin@antecht.com
```

3. **Start Docker containers**:

   Use `docker compose` (if using plugin) or `docker-compose` (if using standalone):
   ```bash
   docker compose up -d --build
   # OR
   docker-compose up -d --build
   ```

4. **Everything is automated!** The setup script will automatically:
   - Install composer dependencies
   - Install npm dependencies
   - Generate application key
   - Set storage permissions
   - Create storage symlink
   - Run database migrations
   - Seed the database (if empty)
   - Build frontend assets
   - Optimize for production (if APP_ENV=production)

   Just wait for the containers to start up!

5. **Set up SSL certificates** (ensure DNS points to your server first):
```bash
chmod +x docker/ssl/init-letsencrypt.sh
./docker/ssl/init-letsencrypt.sh
```

6. **Access the application**:
   - Production: Visit `https://antecht.com`
   - Development: Visit `http://localhost` (if not using SSL)

**Docker includes:**
- ✅ MySQL 8.0 database
- ✅ Automatic database backups (every 6 hours)
- ✅ Nginx web server with SSL/HTTPS support
- ✅ PHP-FPM with all required extensions
- ✅ Let's Encrypt SSL certificates for `antecht.com`
- ✅ Automatic SSL certificate renewal

For detailed Docker documentation, see [DOCKER.md](DOCKER.md).

## Default Login Credentials

After running the seeder, you can login with:
- **Email**: `admin@personalblog.com`
- **Password**: `password`

**Important**: Change the password immediately after first login!

## Key Differences from Simple Blog

1. **No Public Registration**: Users cannot register themselves. Only existing authenticated users can create posts.
2. **Personal Focus**: Branded as "Personal Blog" with tagline "My Thoughts & Stories"
3. **Simplified Navigation**: Removed registration links throughout the application
4. **Owner-Only Content Creation**: Only logged-in users can create and manage blog posts

## Usage

### Creating Blog Posts

1. Sign in to your account
2. Navigate to Dashboard or click "Create Post"
3. Use templates or start from scratch
4. Write your content with AI assistance (optional)
5. Add featured images and attachments
6. Publish your post

### Managing Posts

- View all posts: `/blog-posts`
- Edit posts: Click edit on any post
- View analytics: `/blog-posts/analytics`
- Use templates: `/blog-posts/templates`

### Customizing Branding

Update branding settings in the database:
- Brand name, logo, colors
- Social media links
- Contact information
- Footer content

## Project Structure

```
personal-bloger/
├── app/
│   ├── Http/Controllers/
│   │   ├── BlogController.php      # Blog CRUD operations
│   │   ├── AiController.php        # AI features
│   │   └── ProfileController.php   # User profile
│   └── Models/
│       ├── BlogPost.php            # Blog post model
│       ├── BlogVisitor.php         # Visitor tracking
│       ├── User.php                # User model
│       └── BrandingSetting.php     # Branding settings
├── database/
│   ├── migrations/                 # Database migrations
│   └── seeders/                    # Database seeders
├── resources/
│   └── views/
│       ├── blog/                   # Blog views
│       ├── layouts/                # Layout templates
│       └── auth/                   # Authentication views
└── routes/
    ├── web.php                     # Web routes
    └── api.php                     # API routes
```

## Database Tables

- `users` - User accounts
- `blog_posts` - Blog posts
- `blog_visitors` - Visitor tracking
- `ai_settings` - AI configuration
- `branding_settings` - Branding and customization

## Security

- Authentication required for creating posts
- CSRF protection enabled
- Input validation on all forms
- SQL injection protection via Eloquent ORM
- XSS protection via Blade templating

## License

This project is open-source and available for personal use.
