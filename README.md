**Multi-Tenant Flat & Bill Management System**

A simple Laravel 10 application (Blade + Bootstrap) that manages Buildings, Flats, Tenants and Bills in a multi-tenant fashion.
Roles: Admin, House Owner, Tenant. House Owners can only access their own buildings/flats/bills (column-based tenancy).

**Requirements**

1. PHP 8.2+
2. Composer (dependency management)
3. Node.js (npm) (for frontend build tools like Vite)
4. MySQL / PostgreSQL (database)
5. Laravel 10 (backend framework)
6. Email Sending in Laravel using SMTP (mail service integration)

**Setup instructions (local development)**

Clone & enter project -->
1. git clone https://github.com/IrfanAzad588/Multi-Tenant-Flat-Bill-Management-System.git
2. cd Multi-Tenant-Flat-Bill-Management-System
3. composer install
4. cp .env.example .env
5. php artisan key:generate

6. Edit .env values (example):
APP_URL=http://localhost
APP_URL=http://localhost
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=flat_tenant_bill_management
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=xxx
MAIL_PASSWORD=xxx
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=xxx
MAIL_FROM_NAME="Flat Bill Management"

Run these command
7. Create a MySQL database named "flat_tenant_bill_management".
8. php artisan migrate
9. php artisan db:seed
10. php artisan serve

Install frontend assets (Breeze uses Vite)-->
1. composer require laravel/breeze --dev
2. php artisan breeze:install blade
3. npm install
4. npm run dev

**Credentials**

Admin (Super Admin)
Email: irfanazad588500@gmail.com
Password: irfanazad588500@gmail.com

House Owner
Email: azadazadirfan99@gmail.com
Password: azadazadirfan99@gmail.com

Email: owner1@gmail.com
Password: owner1@gmail.com

**Short description of multi-tenant implementation**

Approach: column-based tenancy (each tenantable model stores owner_id or is related to a model that stores owner_id).
Key elements:
* users.role — identifies admin, owner, or tenant.
* buildings.owner_id — building belongs to a house owner (user with role owner).
* flats.building_id → building.owner_id identifies which owner owns a flat.
* bill_categories.owner_id — categories created by owner and visible only to that owner.
* Queries use scopes and check ownership.
* Middleware role:... checks the user role (e.g., role:owner for owner routes).
* Middleware (e.g., EnsureOwner) for route-level resource checks when an ID is in the route.

**How a bill is created (brief)**

Owner visits Bills create form → selects Flat (must be from their building), selects Bill Category (owner's categories), sets month and amount and optional notes.
Backend BillController@store validates inputs, ensures flat and category belong to the authenticated owner, then creates a bills record:
ampunt, paid_amount, due_amount (e.g. equals amount or carries forward unpaid previous dues per your rules)
status defaults to unpaid
Email notifications:  
• Bill created → notify relevant stakeholders.  
• Bill paid → notify House Owner/Admin.  



