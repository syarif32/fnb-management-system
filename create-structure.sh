#!/bin/bash

# App directories
mkdir -p app/Actions
mkdir -p app/DTOs
mkdir -p app/Enums
mkdir -p app/Services/{Transaction,Store,Product,Attendance,Order,Financial}
mkdir -p app/Repositories
mkdir -p app/Observers
mkdir -p app/Traits
mkdir -p app/Helpers
mkdir -p app/Http/Controllers/{Auth,Api,Dashboard}
mkdir -p app/Http/Middleware
mkdir -p app/Http/Requests
mkdir -p app/Policies
mkdir -p app/Models

# Database directories
mkdir -p database/migrations
mkdir -p database/seeders
mkdir -p database/factories

# Resources directories
mkdir -p resources/js/{Components,Pages,Layouts,Hooks,Utils,Contexts}
mkdir -p resources/js/Components/{UI,Forms,Tables,Charts,Common}
mkdir -p resources/js/Pages/{Auth,Dashboard,Store,Product,Transaction,Attendance,Report,Settings}
mkdir -p resources/views
mkdir -p resources/css

# Public directories
mkdir -p public/{images,uploads,exports}

# Storage directories
mkdir -p storage/app/{public,backups,exports,imports}
mkdir -p storage/framework/{cache,sessions,views}
mkdir -p storage/logs

# Tests directories
mkdir -p tests/Feature/{Transaction,Store,Product,Attendance}
mkdir -p tests/Unit/Services

# Documentation directories
mkdir -p docs/{api,database,deployment,user-manual}

# Config directory
mkdir -p config

# Routes directory
mkdir -p routes

echo "✅ Directory structure created successfully!"
