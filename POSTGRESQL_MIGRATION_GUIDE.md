# PostgreSQL Migration Guide

This document outlines all changes made to migrate the Clinic Management System from MySQL to PostgreSQL (Supabase) compatibility.

## Summary of Changes

### 1. Environment Configuration

**File**: `config/database.php`
- Added support for `DB_SCHEMA` environment variable (defaults to `public`)
- Added support for `DB_SSLMODE` environment variable (defaults to `prefer`)
- These allow Supabase connections with `DB_SSLMODE=require`

**File**: `.env.example.pg`
- Created PostgreSQL-specific environment example
- Includes Supabase connection settings with SSL mode

### 2. Migration Files

All migration files have been updated for PostgreSQL compatibility:

#### `2024_01_09_000001_create_patients_table.php`
- **Changed**: `enum('gender', [...])` → `string('gender', 20)`
- **Reason**: PostgreSQL enum handling differs from MySQL; string with validation is more portable

#### `2024_01_09_000003_create_medicines_table.php`
- **Changed**: `enum('type', [...])` → `string('type', 20)`
- **Reason**: Same as above

#### `2024_01_09_000004_create_treatments_table.php`
- **Changed**: `enum('type_of_treatment', [...])` → `string('type_of_treatment', 20)`
- **Reason**: Same as above

#### `2024_01_09_000005_create_payments_table.php`
- **Changed**: `enum('payment_method', [...])` → `string('payment_method', 20)`
- **Added**: `$table->unique('visit_id')` constraint
- **Reason**: Enforce single-payment-per-visit model at database level

#### `2025_04_25_034323_create_vehicles_table.php`
- **Changed**: `Vehicle_Name` → `vehicle_name` (snake_case)
- **Changed**: `date('year')` → `smallInteger('year')`
- **Changed**: `decimal('price')` → `decimal('price', 10, 2)`
- **Reason**: Year should be integer, not date; explicit decimal precision required

### 3. Model Updates

#### `app/Models/Visit.php`
- **Removed**: `payments()` hasMany relationship
- **Kept**: `payment()` hasOne relationship
- **Reason**: Enforce single-payment-per-visit model

#### `app/Models/Patient.php`
- **Updated**: `getTotalUnpaidAmount()` method
- **Changed**: Now properly sums from single payment per visit
- **Reason**: Fix calculation to work with new payment model

#### `app/Models/Vehicle.php`
- **Changed**: `Vehicle_Name` → `vehicle_name` in fillable
- **Added**: Proper casts for `year`, `mileage`, `price`
- **Reason**: Consistency with snake_case naming convention

### 4. Controller Updates

#### `app/Http/Controllers/DashboardController.php`
- **Updated**: Monthly visit statistics query
- **Added**: Driver-specific date formatting (PostgreSQL `to_char` vs MySQL `DATE_FORMAT`)
- **Reason**: Different SQL dialects for date formatting

#### `app/Http/Controllers/ReportController.php`
- **Updated**: Daily visit trend query
- **Changed**: `DB::raw('DATE(visit_date)')` → `selectRaw('visit_date::date')`
- **Reason**: PostgreSQL-compatible date casting

#### `app/Http/Controllers/PaymentController.php`
- **Updated**: All methods to use single `payment` relationship instead of `payments`
- **Changed**: `store()` method to use `updateOrCreate(['visit_id' => $id], $data)`
- **Reason**: Enforce single-payment-per-visit model

### 5. Seeder Updates

#### `database/seeders/TreatmentSeeder.php`
- **Updated**: Foreign key check toggling
- **Added**: Driver-specific logic:
  - PostgreSQL: `ALTER TABLE treatments DISABLE/ENABLE TRIGGER ALL`
  - MySQL: `SET FOREIGN_KEY_CHECKS=0/1`
- **Reason**: Different FK handling between databases

### 6. Documentation

#### `README.md`
- Complete rewrite with PostgreSQL/Supabase setup instructions
- Added verification test plan
- Documented single-payment-per-visit model
- Added architecture notes

#### `.env.example.pg`
- New file with PostgreSQL/Supabase configuration template
- Includes SSL mode settings

## Migration Checklist

When migrating an existing MySQL database to PostgreSQL:

- [ ] Backup existing MySQL database
- [ ] Export data from MySQL
- [ ] Set up PostgreSQL/Supabase database
- [ ] Copy `.env.example.pg` to `.env`
- [ ] Configure database credentials
- [ ] Run `php artisan migrate:fresh`
- [ ] Import/seed data
- [ ] Verify all functionality (see test plan in README)

## Testing Commands

```bash
# Fresh migration with seeding
php artisan migrate:fresh --seed

# Check migration status
php artisan migrate:status

# Rollback if needed
php artisan migrate:rollback

# Run specific seeder
php artisan db:seed --class=PatientSeeder
```

## Known Limitations

1. **Enum Validation**: String columns are used instead of PostgreSQL enums. Application-level validation should be added to controllers/requests.

2. **Date Formatting**: Some queries use driver-specific SQL. If adding new date formatting, use the pattern:
   ```php
   if (DB::getDriverName() === 'pgsql') {
       // PostgreSQL syntax
   } else {
       // MySQL syntax
   }
   ```

3. **Payment Model**: The unique constraint on `payments.visit_id` enforces single-payment-per-visit. If multiple payments per visit are needed in the future, this constraint must be removed and the model relationships updated.

## Validation Rules to Add

Since enums were converted to strings, add these validation rules to your form requests:

```php
// Patient gender
'gender' => 'required|in:male,female,other',

// Medicine type
'type' => 'required|in:tablet,syrup,injection,bottle,other',

// Treatment type
'type_of_treatment' => 'required|in:checkup,dressing,injection,prescription,other',

// Payment method
'payment_method' => 'required|in:cash,upi,card,other',
```

## Files Changed

### Configuration
- `config/database.php`
- `.env.example.pg` (new)

### Migrations
- `database/migrations/2024_01_09_000001_create_patients_table.php`
- `database/migrations/2024_01_09_000003_create_medicines_table.php`
- `database/migrations/2024_01_09_000004_create_treatments_table.php`
- `database/migrations/2024_01_09_000005_create_payments_table.php`
- `database/migrations/2025_04_25_034323_create_vehicles_table.php`

### Models
- `app/Models/Patient.php`
- `app/Models/Visit.php`
- `app/Models/Vehicle.php`

### Controllers
- `app/Http/Controllers/DashboardController.php`
- `app/Http/Controllers/PaymentController.php`
- `app/Http/Controllers/ReportController.php`

### Seeders
- `database/seeders/TreatmentSeeder.php`

### Documentation
- `README.md`
- `POSTGRESQL_MIGRATION_GUIDE.md` (this file)

## Support

For issues or questions about the PostgreSQL migration, please refer to:
- [Laravel PostgreSQL Documentation](https://laravel.com/docs/database#postgresql)
- [Supabase Documentation](https://supabase.com/docs)
