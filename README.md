# eLibrary App - Basic Version

A simple eLibrary mobile app with Ionic Vue and PHP backend.

## Quick Setup

### Backend Setup

1. Start XAMPP (Apache + MySQL)
2. Open phpMyAdmin: http://localhost/phpmyadmin
3. Run the SQL from `C:\xampp\htdocs\lib\database.sql`
4. Test API: http://localhost/lib/api.php?action=list

### Frontend Setup

```bash
cd "C:\Users\My PC\Desktop\Ionic\cS"
npm install
npm run dev
```

Open: http://localhost:5173

## Features

- View all books
- Add new books
- Edit existing books
- Delete books
- Search functionality
- Form validation

## API Endpoints

Base URL: `http://localhost/lib/api.php`

- GET `?action=list` - Get all books
- GET `?action=get&id=1` - Get single book
- POST `?action=create` - Create book
- POST `?action=update&id=1` - Update book
- DELETE `?action=delete&id=1` - Delete book

## Book Fields

- title (required)
- author (required)
- isbn
- published_year
- genre
- description
- cover_image

## Build APK

```bash
npm run build
npx cap add android
npx cap sync
npx cap open android
```

Then in Android Studio: Build → Build APK(s)

