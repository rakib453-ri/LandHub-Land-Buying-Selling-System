# LandHub — Admin Module and shared project foundation

Original LandHub MVC code, using course folder conventions from https://github.com/hsazzad-prog/WT_Fall2026. Review, modify and test your own work; acknowledge assistance according to course rules. No customer-specific module is included. Shared registration and login support both roles to enable later integration.

## Local setup
1. Extract the folder to C:\xampp\htdocs\LandHub_Admin_Full (or your existing repository folder). Start Apache and MySQL.
2. Import landhub.sql using phpMyAdmin. It creates the shared database `landhub`. Back up existing data and check schema first. Do not overwrite a different existing database without review.
3. Open http://localhost/LandHub_Admin_Full/ (adjust the folder name). Create the initial admin before sharing access; first-admin setup is for local lab use only. Register a test customer for Admin customer management. Customer login needs the teammate's dashboard files before it can enter that dashboard.
4. Use dummy test records, not real personal information. Never commit passwords or database dumps containing user data.

## Admin operations (10)
- Category: add, list, rename, delete unused categories.
- Customer: list, block/activate, delete customers (deletion cascades to associated records).
- Land: list, approve/reject, delete listings.

Admin AJAX is implemented by `control/admin_search_control.php` and `js/admin_search.js`. Session, remember-email cookie, server/client validation and SQL prepared statements are in shared files.

## Merge with teammate
The Customer Full package uses a standalone test database. Copy ONLY its six module-specific files into matching folders in the shared repo: control/customer_control.php, control/customer_search_control.php, model/customer_model.php, view/customer.php, view/land_fields.php, js/customer_search.js. Keep this project's shared DB connection, SQL, authentication, home, header and CSS. Use the shared `landhub` schema, not the standalone test schema. After merging, test both roles together. There is no real payment or legal ownership transfer.

## Tests to perform before submitting
- Invalid form values, duplicate email, password validation, login, logout, cookie and session access checks.
- Add/list/rename/delete a disposable category. A category referenced by a land listing must not be deletable.
- Register dummy customers; live-search by name/email, block, reactivate, and delete a disposable test customer.
- After merging customer files, create a listing as customer; approve/reject/delete as admin. Check both roles and request workflow.
- PHP/JS syntax can be checked locally; live MySQL integration is not yet verified.
