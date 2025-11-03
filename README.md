# Clinic Management System

A comprehensive Laravel-based clinic management system for managing patients, visits, treatments, medicines, and payments. This application is fully compatible with PostgreSQL and Supabase.

## Features

- **Patient Management**: Track patient information, medical history, and payment status
- **Visit Tracking**: Record patient visits with illness descriptions and treatment types
- **Medicine Inventory**: Manage medicine stock, expiry dates, and suppliers
- **Treatment Records**: Document treatments, prescriptions, and dosages
- **Payment Processing**: Handle payments with multiple payment methods (cash, UPI, card)
- **Reports & Analytics**: Generate comprehensive reports on clinic operations
- **Dashboard**: Real-time statistics and insights

## Database Compatibility

This application supports both MySQL and PostgreSQL databases, with full Supabase compatibility.

### PostgreSQL / Supabase Setup

1. **Copy the PostgreSQL environment file**:
   ```bash
   cp .env.example.pg .env
   ```

2. **Configure your database credentials** in `.env`:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=db.your-project.supabase.co
   DB_PORT=5432
   DB_DATABASE=postgres
   DB_USERNAME=postgres
   DB_PASSWORD=your-database-password
   DB_SCHEMA=public
   DB_SSLMODE=require
   ```

   **Note**: For Supabase, `DB_SSLMODE=require` is mandatory for secure connections.

3. **Generate application key**:
   ```bash
   php artisan key:generate
   ```

4. **Run migrations and seed the database**:
   ```bash
   php artisan migrate:fresh --seed
   ```

### MySQL Setup

For MySQL, use the standard `.env.example`:
```bash
cp .env.example .env
```

Configure MySQL credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=clinic_management
DB_USERNAME=root
DB_PASSWORD=
```

## Installation

1. **Clone the repository**:
   ```bash
   git clone <repository-url>
   cd clinic-management
   ```

2. **Install dependencies**:
   ```bash
   composer install
   npm install
   ```

3. **Set up environment** (see Database Compatibility section above)

4. **Build assets**:
   ```bash
   npm run build
   ```

5. **Start the development server**:
   ```bash
   php artisan serve
   ```

6. **Access the application**:
   Open your browser and navigate to `http://localhost:8000`

## Testing the Application

### Verification Test Plan

After setting up the database, verify the following functionality:

1. **Patient Creation**:
   - Navigate to Patients section
   - Create a new patient with name, age, gender, contact, and address
   - Verify patient appears in the list

2. **Visit Creation**:
   - Select a patient
   - Create a new visit with visit date and illness description
   - Mark treatment types (homeopathy, phlebotomy, injected bottle)
   - Verify visit is recorded

3. **Treatment Creation**:
   - For a visit, add treatments
   - Select medicines and specify dosage, quantity, and duration
   - Verify medicine stock is reduced automatically

4. **Payment Processing**:
   - Create or update a payment for a visit
   - Enter total charge and amount paid
   - Select payment method
   - Verify payment status updates correctly
   - **Note**: Single-payment-per-visit model is enforced

5. **Reports**:
   - Check dashboard for statistics
   - View pending payments report
   - Generate clinic overview report
   - Review medicine inventory report

## Architecture Notes

### Payment Model
This application uses a **single-payment-per-visit** model:
- Each visit can have only one payment record
- Payments can be updated to add partial payments
- The `payments.visit_id` column has a unique constraint

### Database Portability
- All enum columns have been converted to string columns with validation
- Date formatting uses driver-specific functions (PostgreSQL `to_char` vs MySQL `DATE_FORMAT`)
- Foreign key handling in seeders is database-aware
- Decimal precision is explicitly defined for all monetary fields

## Project Structure

```
app/
├── Http/Controllers/    # Application controllers
├── Models/             # Eloquent models
database/
├── migrations/         # Database migrations (PostgreSQL compatible)
├── seeders/           # Database seeders
resources/
├── views/             # Blade templates
routes/
└── web.php            # Application routes
```

## Key Models

- **Patient**: Patient information and medical records
- **Visit**: Patient visit records
- **Medicine**: Medicine inventory management
- **Treatment**: Treatment and prescription records
- **Payment**: Payment tracking (single per visit)
- **Vehicle**: Vehicle management (if applicable)

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
