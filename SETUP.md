# Personal Blog Setup Guide

## Quick Setup

1. **Configure Database**:
   Update `.env` file:
   ```env
   DB_DATABASE=personal_blog
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

2. **Create Database**:
   ```sql
   CREATE DATABASE personal_blog;
   ```

3. **Run Migrations & Seeders**:
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Default Login**:
   - Email: `admin@personalblog.com`
   - Password: `password`
   - **Change password immediately after first login!**

## Key Features

✅ **No Public Registration** - Registration routes are disabled
✅ **Authenticated Users Only** - Only logged-in users can create posts
✅ **Personal Blog Branding** - Default name: "Personal Blog"
✅ **Full Branding Control** - Customize colors, logo, social links, contact info
✅ **AI Features** - Content generation and optimization
✅ **Templates** - Professional blog post templates

## Routes Available

### Public Routes
- `/` - Home/Welcome page
- `/blog-posts` - View all blog posts
- `/blog-posts/{slug}` - View individual post
- `/blog-posts/templates` - Browse templates
- `/how-we-work` - About page
- `/login` - Sign in (registration disabled)

### Authenticated Routes (Login Required)
- `/dashboard` - User dashboard
- `/blog-posts/create` - Create new post
- `/blog-posts/{post}/edit` - Edit post
- `/blog-posts/analytics` - View analytics
- `/profile` - Edit profile

## Customization

### Branding Settings
All branding is stored in the `branding_settings` table and can be customized:
- Brand name, tagline, description
- Logo and favicon
- Color palette (primary, secondary, accent)
- Gradient colors
- Social media links
- Contact information
- Footer content

### Creating Additional Users

Since registration is disabled, create users via:
1. Database seeder
2. Tinker: `php artisan tinker`
   ```php
   User::create([
       'name' => 'Your Name',
       'email' => 'your@email.com',
       'password' => Hash::make('your_password'),
       'role' => 'user',
   ]);
   ```

## Notes

- The `register.blade.php` view file still exists but is not accessible (routes removed)
- All registration links have been removed from the UI
- Only authenticated users can create blog posts
- Public users can only view published posts
