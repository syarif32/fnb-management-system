# 🛠️ Development Guide

## Project Structure

```
fnb-management-system/
├── app/
│   ├── Enums/              # PHP 8.1+ Enums (9 files) ✅
│   ├── Models/             # Eloquent Models (14 files) ⏳
│   ├── Http/
│   │   ├── Controllers/    # Request handlers
│   │   ├── Middleware/     # Custom middleware
│   │   └── Requests/       # Form requests
│   ├── Services/           # Business logic
│   ├── Actions/            # Single-purpose actions
│   └── Helpers/            # Helper functions ✅
├── database/
│   └── migrations/         # Database migrations (15+ files) ✅
├── resources/
│   └── js/
│       ├── Components/     # React components
│       └── Pages/          # Inertia pages
└── config/
    └── fnb.php            # Custom config ✅
```

## Current Status

### ✅ Completed
- Project structure
- All 9 Enums
- 3 Core models (User, Store, Product)
- All migration files
- Helper functions
- Configuration file

### ⏳ In Progress
- Remaining 11 models
- Controllers
- Services layer

### 📋 Todo
- Frontend components
- Tests
- Seeders

## Next Steps

1. **Create remaining models:**
   ```bash
   php artisan make:model TransactionItem
   php artisan make:model ProductStockLog
   php artisan make:model OperationalCost
   php artisan make:model OperationalCostCategory
   php artisan make:model Attendance
   php artisan make:model AttendanceSetting
   php artisan make:model GuestOrder
   php artisan make:model BulkOrder
   ```

2. **Run migrations:**
   ```bash
   php artisan migrate
   ```

3. **Create seeders:**
   ```bash
   php artisan make:seeder RoleAndPermissionSeeder
   php artisan make:seeder UserSeeder
   ```

4. **Start development server:**
   ```bash
   php artisan serve
   npm run dev
   ```

## Key Features

### 🔒 Security
- Role-based access control (Spatie Permission)
- 2FA authentication
- Face recognition support
- Activity logging

### 💰 Financial
- Immutable transactions (hash chain)
- Real-time profit calculation
- Operational cost tracking
- Multi-payment methods

### 📍 Location
- GPS-based geofencing
- Distance calculations
- Attendance tracking

### 📊 Reporting
- Daily/monthly profit reports
- Transaction analytics
- Stock management
- Attendance reports

## Development Commands

```bash
# Clear caches
php artisan optimize:clear

# Run tests
php artisan test

# Generate IDE helpers
php artisan ide-helper:generate
php artisan ide-helper:models

# Database
php artisan migrate:fresh --seed
php artisan db:seed --class=RoleAndPermissionSeeder

# Queue
php artisan queue:work
```

## Coding Standards

- Follow PSR-12
- Use type hints
- Document complex methods
- Write tests for critical features
- Use Enums instead of constants

## Git Workflow

```bash
# Feature branch
git checkout -b feature/your-feature
git add .
git commit -m "feat: description"
git push origin feature/your-feature

# Main branches
- main: Production
- develop: Development
- feature/*: Features
```

