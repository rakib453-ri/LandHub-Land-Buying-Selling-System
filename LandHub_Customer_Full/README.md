# LandHub — Customer Module (Member 2)

Standalone local practice copy, using the instructor's `control/`, `model/`, `view/`, `css/`, `js/`, `images/`, `uploads/` conventions. Original LandHub code, not copied from the instructor. No admin dashboard is included. Images and uploads are reserved folders; file upload is not implemented or required by the final lab brief.

## Run independently in XAMPP
1. Extract the ZIP. Copy `LandHub_Customer_Full` to `C:\xampp\htdocs\LandHub_Customer_Full`.
2. Start Apache and MySQL. Open http://localhost/phpmyadmin/ and import `landhub.sql`. It creates a separate `landhub_customer_test` database, to avoid overwriting the shared `landhub` database. If that test database already exists, back it up and check schema compatibility before importing.
3. Open http://localhost/LandHub_Customer_Full/ . Register a customer and log in.
4. Add a listing, view/edit/delete own listings, and view/update your profile. Remember email stores only the email; login still needs a password.
5. To test browsing and purchase requests independently, create two customer accounts. With customer A add a listing. In phpMyAdmin open `landhub_customer_test`, inspect the listing ID, and run `UPDATE lands SET status='approved' WHERE id=1;` only after replacing 1 with your own test listing ID. This simulates admin approval for local practice only. Log out and log in as customer B. Browse/search, send a request, view and cancel it. In the combined project, admin approval is done through the actual admin dashboard.

## Customer database operations
1. Add land (INSERT)
2. View own lands (SELECT)
3. Edit own land (UPDATE)
4. Delete own land (DELETE)
5. Browse/search approved lands (SELECT)
6. Send purchase request (INSERT)
7. View requests (SELECT)
8. Cancel request (DELETE)
9. View profile (SELECT)
10. Update profile (UPDATE)

AJAX: `js/customer_search.js` calls `control/customer_search_control.php`, which returns JSON. Session, email cookie, PHP and JS validation are included in shared support files. No payments or actual land transfer.

## Git integration: ONLY copy these six member-specific files
- control/customer_control.php
- control/customer_search_control.php
- model/customer_model.php
- view/customer.php
- view/land_fields.php
- js/customer_search.js

All other files are standalone support copies. Do NOT overwrite the main project's shared login, registration, home, header, database connection, SQL or other support files with these copies. Main project must already contain common.php, account_model.php, db.php, header.php, shared CSS, and both-role authentication and database schema. If not, coordinate with the admin member first.

After accepting the GitHub collaborator invite, clone/pull the existing repository, branch, and copy the six files into their matching folders. Review, understand, modify as needed and test your own work before committing.

```powershell
git clone https://github.com/rakib453-ri/LandHub-Land-Buying-Selling-System.git
cd LandHub-Land-Buying-Selling-System
git switch -c customer-module
# Copy the six files into the respective folders before running git add.
git add control/customer_control.php control/customer_search_control.php model/customer_model.php view/customer.php view/land_fields.php js/customer_search.js
git status
git commit -m "Implement and test customer module"
git push -u origin customer-module
```
Create a pull request and have the group leader review/merge it. Use your own GitHub identity. Do not claim generated code as independently written; follow the instructor's rules on AI assistance.

PHP and JavaScript syntax checked; live MySQL/XAMPP tests remain necessary.
