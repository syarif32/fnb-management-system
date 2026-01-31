# 🚀 INSTALLATION & USAGE GUIDE

## 📦 Package Contents

Anda telah menerima **FnB Management System** - complete Laravel 11 project foundation dengan semua file yang diperlukan untuk memulai development.

### ✅ What's Inside

```
fnb-management-system.tar.gz (28KB)
│
├── 📁 app/
│   ├── Enums/ (9 files)          ✅ Complete
│   ├── Models/ (6 files)          ✅ Core models
│   └── Helpers/ (1 file)          ✅ Utilities
│
├── 📁 database/
│   └── migrations/ (15 files)     ✅ All tables
│
├── 📁 config/
│   └── fnb.php                    ✅ Custom config
│
├── 📄 composer.json               ✅ Backend deps
├── 📄 package.json                ✅ Frontend deps
├── 📄 .env.example                ✅ Environment
├── 📄 README.md                   ✅ Overview
├── 📄 DEVELOPMENT.md              ✅ Dev guide
├── 📄 PROJECT-INDEX.md            ✅ Complete index
│
└── 🛠️ Setup Scripts (4 files)     ✅ Automation
```

---

## 🎯 STEP 1: Extract Project

```bash
# Extract the archive
tar -xzf fnb-management-system.tar.gz

# Navigate to project
cd fnb-management-system

# Verify structure
ls -la
```

---

## 🎯 STEP 2: Install Dependencies

### Backend (PHP/Composer)

```bash
# Install Laravel & packages
composer install

# This will install:
# - Laravel 11
# - Spatie Permission & Activity Log
# - Intervention Image
# - Maatwebsite Excel
# - Laravel Sanctum
# - DomPDF
# - And more...
```

### Frontend (Node/NPM)

```bash
# Install React & dependencies
npm install

# This will install:
# - React 18
# - Inertia.js
# - Tailwind CSS
# - Headless UI
# - Recharts
# - And more...
```

---

## 🎯 STEP 3: Environment Setup

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Edit .env file
nano .env  # or use your preferred editor
```

### Required .env Configuration

```env
# Application
APP_NAME="FnB Management System"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fnb_management
DB_USERNAME=root
DB_PASSWORD=your_password

# Redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Session & Cache
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

---

## 🎯 STEP 4: Database Setup

```bash
# Create database
mysql -u root -p
```

```sql
CREATE DATABASE fnb_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

```bash
# Run migrations
php artisan migrate

# Expected output:
# ✓ 2026_01_31_100001_create_users_table
# ✓ 2026_01_31_100002_create_stores_table
# ✓ 2026_01_31_100003_create_store_user_table
# ... (15 migrations total)
```

---

## 🎯 STEP 5: Publish Package Configs

```bash
# Spatie Permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

# Spatie Activity Log
php artisan vendor:publish --provider="Spatie\Activitylog\ActivitylogServiceProvider"

# Run additional migrations
php artisan migrate
```

---

## 🎯 STEP 6: Create Seeders (Next Steps)

```bash
# Create role seeder
php artisan make:seeder RoleAndPermissionSeeder
```

Edit `database/seeders/RoleAndPermissionSeeder.php`:

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Enums\UserRole;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'view stores',
            'create stores',
            'edit stores',
            'delete stores',
            'view transactions',
            'create transactions',
            'view reports',
            'manage users',
            'view products',
            'manage products',
            'view operational costs',
            'create operational costs',
            'edit operational costs',
            'check attendance',
            'view own transactions',
            'create orders',
            'view own orders',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        foreach (UserRole::cases() as $roleEnum) {
            $role = Role::create(['name' => $roleEnum->value]);
            $role->givePermissionTo($roleEnum->permissions());
        }
    }
}
```

Run seeder:

```bash
php artisan db:seed --class=RoleAndPermissionSeeder
```

---

## 🎯 STEP 7: Create Admin User

```bash
php artisan tinker
```

```php
use App\Models\User;
use App\Enums\UserRole;

$admin = User::create([
    'name' => 'Super Admin',
    'email' => 'admin@fnb.com',
    'password' => bcrypt('password'),
    'email_verified_at' => now(),
    'is_active' => true,
]);

$admin->assignRole(UserRole::SUPER_ADMIN->value);

exit
```

---

## 🎯 STEP 8: Start Development

### Terminal 1: Laravel Server

```bash
php artisan serve

# Output:
# Server running on [http://127.0.0.1:8000]
```

### Terminal 2: Vite Dev Server

```bash
npm run dev

# Output:
# VITE v5.x.x ready in xxx ms
# ➜ Local: http://localhost:5173/
```

### Access Application

Open browser: **http://localhost:8000**

---

## 📋 Verification Checklist

After installation, verify:

- [ ] All dependencies installed (`composer install`, `npm install`)
- [ ] Environment configured (`.env`)
- [ ] Database created and migrated
- [ ] Roles and permissions seeded
- [ ] Admin user created
- [ ] Laravel server running (port 8000)
- [ ] Vite running (port 5173)
- [ ] Can access application in browser
- [ ] No errors in console

---

## 🔨 Development Workflow

### Daily Development

```bash
# Start servers (2 terminals)
Terminal 1: php artisan serve
Terminal 2: npm run dev
```

### Making Changes

```bash
# Clear caches after config changes
php artisan optimize:clear

# Run migrations after schema changes
php artisan migrate

# Build assets for production
npm run build
```

### Git Workflow

```bash
# Create feature branch
git checkout -b feature/your-feature

# Make changes, commit
git add .
git commit -m "feat: description"

# Push to remote
git push origin feature/your-feature
```

---

## 🏗️ Next Development Steps

### Phase 2: Complete Models (Week 5-6)

Create remaining 8 models:

```bash
php artisan make:model TransactionItem -m
php artisan make:model ProductStockLog -m
php artisan make:model OperationalCost -m
php artisan make:model OperationalCostCategory -m
php artisan make:model Attendance -m
php artisan make:model AttendanceSetting -m
php artisan make:model GuestOrder -m
php artisan make:model BulkOrder -m
```

### Phase 3: Create Services (Week 7-10)

```bash
mkdir -p app/Services
touch app/Services/TransactionService.php
touch app/Services/ProductService.php
touch app/Services/StoreService.php
touch app/Services/AttendanceService.php
touch app/Services/FinancialReportService.php
```

### Phase 4: Build Controllers (Week 11-14)

```bash
php artisan make:controller DashboardController
php artisan make:controller TransactionController
php artisan make:controller ProductController
php artisan make:controller StoreController
php artisan make:controller AttendanceController
php artisan make:controller ReportController
```

### Phase 5: Frontend Development (Week 15-20)

Create React components in `resources/js/`:

```
Components/
├── UI/
│   ├── Button.jsx
│   ├── Card.jsx
│   └── Modal.jsx
├── Forms/
│   ├── ProductForm.jsx
│   └── TransactionForm.jsx
└── Tables/
    ├── ProductTable.jsx
    └── TransactionTable.jsx
```

---

## 📚 Documentation References

Semua dokumentasi lengkap tersedia di:

1. **PROJECT-INDEX.md** - Complete project overview
2. **README.md** - Project introduction
3. **DEVELOPMENT.md** - Development guide
4. **Original docs/** - Your uploaded documentation:
   - 00-PRE-DEVELOPMENT-CHECKLIST.md
   - 01-PHASE-1-DATABASE-MIGRATIONS.md
   - 02-PHASE-1-MIGRATIONS-CONTINUED.md
   - 03-PROJECT-STRUCTURE.md
   - 04-ENUMS.md
   - 05-MODELS-PART-1.md
   - IMPLEMENTATION-ROADMAP.md
   - DEPLOYMENT-GUIDE.md
   - PROJECT-SUMMARY.md

---

## 🆘 Common Issues & Solutions

### Issue: Composer install fails

```bash
composer clear-cache
composer install --no-scripts
composer dump-autoload
```

### Issue: NPM install fails

```bash
rm -rf node_modules package-lock.json
npm cache clean --force
npm install
```

### Issue: Migration fails

```bash
# Drop and recreate database
php artisan migrate:fresh

# Or rollback and re-run
php artisan migrate:rollback
php artisan migrate
```

### Issue: Permission denied (Linux/Mac)

```bash
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R $USER:www-data storage bootstrap/cache
```

### Issue: Redis connection failed

```bash
# Start Redis
# Mac: brew services start redis
# Linux: sudo systemctl start redis
# Windows WSL: sudo service redis-server start

# Test connection
redis-cli ping  # Should return PONG
```

---

## 🎯 Success Criteria

Your setup is successful when:

✅ `php artisan serve` runs without errors
✅ `npm run dev` compiles successfully
✅ Database has all 15 tables
✅ Admin user can login
✅ No errors in browser console
✅ All models load correctly
✅ Enums work properly

---

## 🚀 Production Deployment

Saat siap deploy ke production, lihat **DEPLOYMENT-GUIDE.md** untuk:

- Server configuration
- Environment optimization
- Security hardening
- Backup strategy
- Performance tuning

---

## 💡 Pro Tips

1. **Use IDE Helpers**
   ```bash
   composer require --dev barryvdh/laravel-ide-helper
   php artisan ide-helper:generate
   php artisan ide-helper:models
   ```

2. **Enable Debugbar (Development Only)**
   ```bash
   composer require --dev barryvdh/laravel-debugbar
   ```

3. **Code Formatting**
   ```bash
   composer require --dev laravel/pint
   ./vendor/bin/pint
   ```

4. **Database GUI**
   - Use TablePlus, DBeaver, or phpMyAdmin
   - View schema and data visually

5. **Testing**
   ```bash
   php artisan test
   php artisan test --filter=TransactionTest
   ```

---

## 📞 Getting Help

If you encounter issues:

1. Check error logs: `storage/logs/laravel.log`
2. Review `.env` configuration
3. Verify database connection
4. Check Redis connection
5. Review documentation files
6. Search Laravel documentation

---

## 🎉 You're Ready!

Project foundation sudah siap! Ikuti roadmap di **IMPLEMENTATION-ROADMAP.md** untuk development lengkap.

**Happy coding! 🚀**

---

**Last Updated:** January 31, 2026
**Version:** 1.0.0
