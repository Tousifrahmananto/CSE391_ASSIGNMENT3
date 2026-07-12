Car Workshop Appointment System

Setup:
1. Start Apache and MySQL in XAMPP.
2. Open http://localhost/phpmyadmin/
3. Import setup.sql.
4. Copy this folder to C:\xampp\htdocs\car-workshop-appointment if it is not already there.
5. Open http://localhost/car-workshop-appointment/

Pages:
- index.php: user appointment form
- login.php: admin login page
- admin.php: admin appointment list and edit page

Admin login:
- user id: loop_admin
- password: TomatoLoop_@21
- stored in the admin_users table as a hashed password

Database settings are in db.php. XAMPP defaults are already used:
- host: localhost
- user: root
- password: empty
- database: car_workshop

Hosting:
1. Use PHP hosting that includes MySQL and phpMyAdmin.
2. Create a MySQL database in the hosting control panel.
3. Import setup.sql into that database.
4. Set these environment variables if your host supports them:
   DB_HOST, DB_PORT, DB_USER, DB_PASS, DB_NAME
5. If your host does not support environment variables, copy db.local.example.php to db.local.php and put the database values from the hosting control panel there.
6. Do not commit db.local.php. It is ignored by Git.
