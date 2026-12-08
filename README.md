# Atelier Laundry

A Laravel application for managing laundry customers, employees, service types, transactions, and date-range reports. The interface uses a responsive soft-neumorphic theme; dashboard and report figures are calculated from the configured database.

## Database compatibility

The application is mapped to the existing MySQL schema in `db_laundry`:

- `karyawan` (`Id_Karyawan`, `Nama_Karyawan`, `No_Telp`)
- `pelanggan` (`Id_Pelanggan`, `Nama_Pelanggan`, `No_Telp`, `Alamat`)
- `jenis_barang` (`Id_Jenis`, `Nama_Barang`, `Tarif`)
- `transaksi` (`Id_Trans`, `Date`, `Id_Karyawan`, `Id_Pelanggan`, `Id_Jenis`, `Berat`, `Tarif`, `Total`, `Notes`)

The existing tables and foreign keys were inspected before implementation. They already match the requested ERD, so this application does not add duplicate laundry-table migrations, alter the schema, or seed business data. `transaksi.Tarif` is retained as the historical price snapshot. Do not run `migrate:fresh`, `refresh`, or `reset` against this database.

## Local setup

1. Install PHP 8.3+ with the PDO MySQL extension, Composer, Node.js 22.12+, and npm.
2. Install PHP dependencies:

   ```sh
   composer install
   ```

3. Configure `.env` for the existing MySQL database:

   ```dotenv
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_laundry
   DB_USERNAME=your_database_user
   DB_PASSWORD=your_database_password
   ```

   Keep credentials out of source control. The four laundry tables must exist before starting the application.

4. Install frontend dependencies and compile assets:

   ```sh
   npm install
   npm run build
   ```

5. Start Laravel:

   ```sh
   php artisan serve
   ```

The app does not require `php artisan migrate` for the existing laundry tables. It does not create business records; the dashboard uses the records already in MySQL.

## Deployment

1. Provision the existing ERD-compatible tables and configure production database credentials through environment variables.
2. Set `APP_ENV=production`, `APP_DEBUG=false`, and a secure unique `APP_KEY`.
3. Install production PHP dependencies and build frontend assets:

   ```sh
   composer install --no-dev --optimize-autoloader
   npm ci
   npm run build
   ```

4. Point the web server document root to `public/`, configure HTTPS, and ensure `storage/` and `bootstrap/cache/` are writable by the application user.
5. Run Laravel cache optimizations after deploying:

   ```sh
   php artisan optimize
   ```

6. Configure backups and restrict access to the management application at the web server or trusted network boundary. This project currently has no sign-in/role-management flow; do not expose its management routes publicly until access control has been added.

## Features

- Database-backed dashboard, seven-day transaction chart, and recent transactions.
- Searchable and paginated CRUD for customers, employees, service types, and transactions.
- Transaction validation and server-side total calculation (`weight × tariff`); each transaction stores its own tariff snapshot.
- Foreign-key-aware deletion guards for customers, employees, and service types.
- Date-filtered operational reports, print layout, and spreadsheet-safe CSV export.
- Responsive navigation, form feedback, confirmation prompts, and Indonesian Rupiah/date formatting.
