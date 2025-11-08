# Laravel CMS Company Profile

CMS berbasis Laravel untuk mengelola website company profile dengan dashboard admin yang lengkap dan tampilan frontend yang profesional dengan warna biru putih.

## Fitur Utama

### Dashboard Admin
- **Authentication**: Form login yang aman dengan validasi
- **Dashboard**: Statistik dan quick actions
- **Sidebar Minimizable**: Sidebar yang bisa diperkecil/minimize untuk menghemat space
- **CRUD Management**:
  - **Users**: Kelola user untuk login admin
  - **About**: Kelola informasi tentang perusahaan
  - **Services**: Kelola layanan yang ditawarkan
  - **Projects**: Kelola portfolio proyek
  - **Contacts**: Lihat pesan dari formulir kontak

### Frontend
- **Homepage**: Landing page dengan hero section, about preview, services, dan projects
- **About Page**: Halaman tentang perusahaan dengan vision dan mission
- **Services Page**: Daftar semua layanan yang ditawarkan
- **Projects Page**: Portfolio proyek dengan pagination
- **Contact Page**: Formulir kontak dengan Google Maps integration
- **Design**: UI yang rapih dan profesional dengan warna biru putih
- **Responsive**: Mobile-friendly design

## Requirements

- PHP >= 8.2
- Composer
- MySQL/MariaDB atau SQLite
- Node.js & NPM (optional, untuk asset compilation)

## Instalasi

### 1. Clone Repository

```bash
git clone <repository-url>
cd rizkiebud
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Setup Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure Database

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cms_company
DB_USERNAME=root
DB_PASSWORD=
```

**ATAU** untuk SQLite (install php-sqlite3 terlebih dahulu):

```env
DB_CONNECTION=sqlite
# Hapus atau comment DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
```

### 5. Create Database

Untuk MySQL/MariaDB, buat database baru:

```bash
mysql -u root -p
CREATE DATABASE cms_company;
exit;
```

Untuk SQLite:

```bash
touch database/database.sqlite
```

### 6. Run Migrations

```bash
php artisan migrate
```

### 7. Seed Database (Opsional tapi Direkomendasikan)

Ini akan membuat:
- Admin user dengan email: **admin@admin.com**, password: **password**
- Sample data untuk About, Services, dan Projects

```bash
php artisan db:seed
```

### 8. Create Storage Link

```bash
php artisan storage:link
```

### 9. Run Application

```bash
php artisan serve
```

Aplikasi akan berjalan di: `http://localhost:8000`

## Login Admin

Setelah seeding database, gunakan kredensial berikut untuk login:

- **URL**: `http://localhost:8000/login`
- **Email**: `admin@admin.com`
- **Password**: `password`

## Struktur Project

```
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php          # Login/Logout
│   │   ├── FrontendController.php      # Frontend pages
│   │   └── Admin/
│   │       ├── DashboardController.php
│   │       ├── AboutController.php
│   │       ├── ServiceController.php
│   │       ├── ProjectController.php
│   │       ├── ContactController.php
│   │       └── UserController.php
│   └── Models/
│       ├── User.php
│       ├── About.php
│       ├── Service.php
│       ├── Project.php
│       └── Contact.php
├── database/
│   ├── migrations/
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/views/
│   ├── layouts/
│   │   └── frontend.blade.php         # Frontend layout
│   ├── auth/
│   │   └── login.blade.php            # Login page
│   ├── admin/
│   │   ├── layouts/
│   │   │   └── app.blade.php          # Admin layout dengan sidebar
│   │   ├── dashboard.blade.php
│   │   ├── about/                     # CRUD About
│   │   ├── services/                  # CRUD Services
│   │   ├── projects/                  # CRUD Projects
│   │   ├── contacts/                  # View Contacts
│   │   └── users/                     # CRUD Users
│   └── frontend/
│       ├── index.blade.php            # Homepage
│       ├── about.blade.php            # About page
│       ├── services.blade.php         # Services page
│       ├── projects.blade.php         # Projects page
│       └── contact.blade.php          # Contact page
└── routes/
    └── web.php
```

## Fitur Detail

### Admin Dashboard

#### Minimizable Sidebar
- Klik icon hamburger di navbar untuk minimize/maximize sidebar
- Ketika di-minimize, hanya icon yang ditampilkan
- Animasi smooth transition

#### CRUD About
- Create, Read, Update, Delete informasi perusahaan
- Upload image
- Fields: Title, Description, Vision, Mission, Image

#### CRUD Services
- Manage layanan perusahaan
- Icon support dengan Bootstrap Icons
- Upload image
- Fields: Name, Description, Icon, Image

#### CRUD Projects
- Manage portfolio proyek
- Fields: Title, Description, Client, Start Date, End Date, Status, Image
- Status: Ongoing, Completed, Pending

#### Contact Management
- View pesan dari contact form
- Mark as read/unread
- Delete messages
- Fields: Name, Email, Phone, Subject, Message, Status

#### User Management
- Create, Edit, Delete users
- Password hashing otomatis
- Email unique validation

### Frontend

#### Homepage
- Hero section dengan CTA buttons
- About preview dengan image
- Services grid (6 items)
- Projects showcase (6 items)
- Call-to-action section

#### Responsive Design
- Mobile-first approach
- Breakpoints untuk mobile, tablet, desktop
- Touch-friendly navigation

#### Color Scheme
- **Primary Blue**: #2563eb
- **Dark Blue**: #1e40af
- **Light Blue**: #dbeafe
- **White**: #ffffff
- Clean and professional appearance

## Tech Stack

- **Backend**: Laravel 12
- **Frontend**: Bootstrap 5
- **Icons**: Bootstrap Icons
- **Fonts**: Inter (Google Fonts)
- **Database**: MySQL/SQLite
- **Authentication**: Laravel Built-in Auth

## Tips & Troubleshooting

### Error 500 - Internal Server Error
- Pastikan storage dan bootstrap/cache writable:
  ```bash
  chmod -R 775 storage bootstrap/cache
  ```

### Database Connection Error
- Periksa kredensial database di file `.env`
- Pastikan MySQL service running
- Untuk SQLite, pastikan file database.sqlite ada

### Image Upload Not Working
- Jalankan: `php artisan storage:link`
- Pastikan folder storage/app/public writable

### Sidebar Not Minimizing
- Pastikan JavaScript enabled di browser
- Check console untuk error

## Customization

### Mengubah Warna
Edit file `resources/views/layouts/frontend.blade.php` dan `resources/views/admin/layouts/app.blade.php`:

```css
:root {
    --primary-blue: #YOUR_COLOR;
    --dark-blue: #YOUR_COLOR;
    --light-blue: #YOUR_COLOR;
}
```

### Mengubah Company Name
Edit di:
- `resources/views/layouts/frontend.blade.php` (navbar & footer)
- `resources/views/admin/layouts/app.blade.php` (sidebar brand)

### Menambah Fields
1. Tambahkan column di migration
2. Run migration: `php artisan migrate`
3. Update Model fillable
4. Update Controller validation
5. Update Views (form & display)

## Production Deployment

1. Set environment ke production:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   ```

2. Generate production key:
   ```bash
   php artisan key:generate
   ```

3. Optimize aplikasi:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

4. Setup proper permissions:
   ```bash
   chmod -R 755 storage bootstrap/cache
   ```

## Support

Untuk pertanyaan dan issue, silakan buat issue di repository ini.

## License

This project is open-sourced software licensed under the MIT license.
