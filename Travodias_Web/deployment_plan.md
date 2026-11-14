# Deployment Plan — Travodias Tours cPanel Installation

This document details the step-by-step instructions to deploy the Travodias Tours website and admin console to your cPanel hosting environment under the subdirectory `travodias` on the domain `clients.csbodima.lk`.

---

## Deployment Parameters
- **Target URL:** `http://clients.csbodima.lk/travodias/`
- **Admin Console URL:** `http://clients.csbodima.lk/travodias/admin-os/`
- **Database Dump File:** `database.sql` (located in the project root folder)

---

## Step 1: Create a MySQL Database in cPanel
1. Log in to your cPanel dashboard.
2. Under the **Databases** section, click on **MySQL® Database Wizard**.
3. **Create Database:** Enter a database name (e.g. `travodias` or `csbodima_travodias`) and click **Next Step**.
4. **Create Database User:** Enter a username (e.g. `csbodima_travo`) and generate a secure password. Write down the username and password, then click **Create User**.
5. **Assign Privileges:** Check the checkbox for **ALL PRIVILEGES** to grant the user complete access to the database, then click **Next Step** to finalize database creation.

---

## Step 2: Import the SQL Schema
1. Go back to your cPanel home page.
2. Under the **Databases** section, click on **phpMyAdmin**.
3. In phpMyAdmin, click on your newly created database in the left sidebar.
4. Click on the **Import** tab at the top.
5. Under "File to import", click **Choose File** and select [database.sql](file:///Users/nimnada_nk/Projects/DESIGN%20WORKS/Travodias%20Tours/Travodias_Web/database.sql) from your local project files.
6. Scroll down and click the **Import** (or **Go**) button to execute the schema and populate default seeded data.

---

## Step 3: Configure Database Credentials
You need to update [config.php](file:///Users/nimnada_nk/Projects/DESIGN%20WORKS/Travodias%20Tours/Travodias_Web/admin-os/config.php) to link the PHP backend to your cPanel database.

1. Locate the file `admin-os/config.php` in your project folder.
2. Edit the file (locally or via cPanel File Manager Editor) and configure lines 7–10:
   ```php
   // Database Credentials
   define('DB_HOST', 'localhost'); // Set to 'localhost' (standard on cPanel)
   define('DB_USER', 'csbodima_travo'); // Replace with your cPanel database username
   define('DB_PASS', 'YOUR_DB_PASSWORD'); // Replace with your cPanel database user password
   define('DB_NAME', 'csbodima_travodias'); // Replace with your cPanel database name
   ```
3. Save the file.

---

## Step 4: Upload Project Files to cPanel
1. Compress your entire project folder (`Travodias_Web`) into a single ZIP file (e.g. `travodias.zip`). Ensure `index.html` is at the root of the ZIP file (not nested inside a double folder).
2. In your cPanel dashboard, open the **File Manager**.
3. Navigate to the root directory for `clients.csbodima.lk` (this is typically inside `public_html/clients` or `public_html/travodias` depending on your subdomain's document root configuration).
4. Create a new folder named `travodias` in the domain directory if it doesn't already exist. Double-click to open it.
5. Click **Upload** in the File Manager toolbar, drag and drop your `travodias.zip` file, and wait for the upload to reach 100%.
6. Select the uploaded ZIP file in File Manager, click **Extract** in the top toolbar, and extract it directly into the `travodias` directory.
7. You may delete the ZIP file afterwards to save storage space.

---

## Step 5: Verification & Initial Login
1. Open your browser and navigate to:
   - **Main Website:** `http://clients.csbodima.lk/travodias/`
   - **Admin Console:** `http://clients.csbodima.lk/travodias/admin-os/login.php`
2. Log in using the default credentials:
   - **Username:** `travo_miyuru`
   - **Password:** `Travo@2000.MSD`
3. **IMPORTANT SECURITY ACTION:** Immediately after logging in, go to the **Admin Users** tab in the sidebar, click **Edit** on `travo_miyuru`, and update the password to a secure, private one. Alternatively, register a new administrator account and delete `travo_miyuru`.
