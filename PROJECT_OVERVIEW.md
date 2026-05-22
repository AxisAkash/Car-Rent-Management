# Project Overview and Implementation Report

## Source Requirement Summary
The uploaded PDF requires an Online Car Rent system for two roles: ADMIN and MEMBER. The system must include authentication, profile management, featured cars, category browsing, admin car management, member ordering, invoice, payment selection, rental history, and blog posting/deleting. It must follow PHP MVC, use prepared statements, session-based authentication, server-side validation, JS validation, AJAX/JSON, secure file uploads, and a clean responsive UI.

## Actors

### ADMIN
- Login/logout and profile management.
- View dashboard statistics.
- Create, read, update, delete car listings.
- Upload car images.
- Delete member accounts.
- View all rent order history.
- Filter orders by status/date.
- Update order status.
- Delete any blog post.

### MEMBER
- Register/login/logout and profile management.
- Browse featured cars and categories.
- View car details.
- Place orders with start/end dates.
- View invoice.
- Cancel or finalize order.
- Select payment method and confirm payment.
- View rental history in profile.
- Post blog experience.
- Delete own blog posts.

## Technologies Used
- PHP 8+ with custom MVC architecture.
- MySQL/MariaDB database.
- PDO with prepared statements.
- HTML5, CSS3, JavaScript Fetch API.
- Chart.js for dashboard chart.
- Custom responsive CSS with modern gradient UI.

## Database Schema

### users
Stores admin/member account data, hashed password, profile picture, address, phone, and creation date.

### cars
Stores car listing data, type/category, price per day, status, image, and description.

### orders
Stores member rent orders with car, date range, calculated total, status, payment method, and order date.

### payments
Stores payment confirmation information linked to an order.

### blogs
Stores blog experience posts with author information.

### remember_tokens
Extra support table for secure Remember Me cookies. It does not change the shared required tables.

## MVC Structure

### config/
- `config.php`: app constants, DB config, helper functions.
- `database.php`: PDO connection.
- `routes.php`: all route definitions.

### core/
- `Router.php`: maps routes to controllers.
- `Controller.php`: view rendering and JSON responses.
- `Model.php`: base model with PDO connection.
- `Auth.php`: login, logout, role gates, remember-me.
- `Session.php`: session and flash messages.
- `Csrf.php`: CSRF token generation and verification.
- `Validator.php`: reusable validation.
- `Upload.php`: secure image upload and delete.

### controllers/
- `AuthController.php`: registration, login, logout.
- `HomeController.php`: landing/home page, featured cars, categories.
- `ProfileController.php`: profile update, password change, member rental history.
- `CarController.php`: public/member car browsing and details.
- `AdminController.php`: dashboard, car CRUD, member delete, order history/status.
- `OrderController.php`: order placement, invoice, cancel, payment, success, AJAX calculation.
- `BlogController.php`: AJAX blog create/delete and blog listing.

### models/
- `User.php`: user CRUD, remember token handling.
- `Car.php`: car CRUD and category/featured queries.
- `Order.php`: order creation, history, statuses, stats.
- `Payment.php`: payment insertion.
- `Blog.php`: blog create/read/delete.

### views/
Contains all UI pages and reusable partials.

## Module-by-Module Implementation

### Module 1: Authentication and Profile
Files:
- `app/controllers/AuthController.php`
- `app/controllers/ProfileController.php`
- `app/models/User.php`
- `app/views/auth/login.php`
- `app/views/auth/register.php`
- `app/views/profile/index.php`

What it does:
- Registers admin/member users.
- Validates unique email and password length.
- Stores password using `password_hash()`.
- Logs in using `password_verify()`.
- Supports secure Remember Me cookie via token table.
- Updates profile data and profile image.
- Changes password only after verifying current password.

How to test:
- Register new member.
- Login with valid credentials.
- Try invalid password.
- Update profile.
- Upload profile image.
- Change password.

### Module 2: Admin Panel
Files:
- `app/controllers/AdminController.php`
- `app/models/Car.php`
- `app/models/Order.php`
- `app/models/User.php`
- `app/views/admin/*`

What it does:
- Admin-only access gate.
- Shows dashboard statistics.
- Creates, edits, deletes cars.
- Blocks car delete when order history exists to protect data integrity.
- Deletes members through AJAX.
- Shows all rent orders with filters.
- Updates order status through AJAX.

How to test:
- Login as admin.
- Add a car with JPEG/PNG image under 2MB.
- Edit car price/status.
- Delete a car with no order history.
- Try deleting a car that has order history.
- Delete a member.
- Filter orders.
- Update status inline.

### Module 3: Member Rent Order
Files:
- `app/controllers/OrderController.php`
- `app/models/Order.php`
- `app/models/Payment.php`
- `app/views/orders/*`
- `public/assets/js/order.js`

What it does:
- Member-only rent process.
- Selects car and date range.
- Validates dates both client-side and server-side.
- Calculates total cost using AJAX.
- Creates pending order.
- Shows invoice.
- Cancels pending order.
- Finalizes order through payment form.
- Stores payment and confirms order.
- Shows success page.
- Displays history in profile.

How to test:
- Login as member.
- Open car details.
- Select valid future dates.
- Confirm AJAX total cost.
- Submit and view invoice.
- Cancel once.
- Create another order and pay.
- Check profile rental history.

### Module 4: Blog
Files:
- `app/controllers/BlogController.php`
- `app/models/Blog.php`
- `app/views/blog/index.php`
- `public/assets/js/blog.js`

What it does:
- Displays all blogs.
- Logged-in users post blogs through AJAX.
- Members delete only their own posts.
- Admin deletes any post.
- Sanitizes output using `htmlspecialchars()`.

How to test:
- Login as member and post a blog.
- Delete own blog.
- Login as another member and verify delete button does not appear for others' posts.
- Login as admin and delete any blog.

## Security and Coding Standards
- SQL injection prevention through PDO prepared statements.
- Password security with `password_hash()` and `password_verify()`.
- CSRF tokens on all POST and AJAX requests.
- XSS prevention through output escaping helper `e()`.
- MIME and size validation for image uploads.
- Role-based access protection in controllers.
- Session regeneration on login.
- JSON response for AJAX endpoints.
- Server-side validation before every database write.

## Routing Structure
- `/` landing/member home
- `/register`, `/login`, `/logout`
- `/profile`
- `/cars`, `/cars/{id}`, `/cars/{id}/order`
- `/orders/{id}/invoice`, `/orders/{id}/payment`, `/orders/{id}/success`
- `/blog`
- `/admin/dashboard`
- `/admin/cars`, `/admin/cars/create`, `/admin/cars/{id}/edit`
- `/admin/members`
- `/admin/orders`
- `/api/orders/calculate`
- `/api/blogs`, `/api/blogs/{id}/delete`

## Final Project Structure Tree
See `README.md` and the actual folder tree in the package.

## Setup Instructions
1. Copy project folder into XAMPP `htdocs`.
2. Import `database/schema.sql` into phpMyAdmin.
3. Check database settings in `app/config/config.php`.
4. Open `http://localhost/online-car-rent/public`.

## Run Instructions
Use XAMPP Apache/MySQL or PHP built-in server as explained in `README.md`.

## Testing Instructions
Follow the checklist in `README.md`.

## Common Error Fixes
See `README.md` for 404, DB connection, upload permission, BASE_URL, and CDN issues.

## Deployment Guidance
See `README.md` for production settings and public root guidance.
