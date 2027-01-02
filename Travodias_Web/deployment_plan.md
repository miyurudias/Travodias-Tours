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

## Step 3 Configure the database

Set TRAVODIAS_DB_HOST, TRAVODIAS_DB_USER, TRAVODIAS_DB_PASS and TRAVODIAS_DB_NAME in the hosting environment. Keep private/ outside the public document root.

## Step 4: Upload Project Files to cPanel
1. Compress your entire project folder (`Travodias_Web`) into a single ZIP file (e.g. `travodias.zip`). Ensure `index.php` is at the root of the ZIP file (not nested inside a double folder).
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
2. For an empty admin table, set TRAVODIAS_ADMIN_USER, TRAVODIAS_ADMIN_EMAIL and TRAVODIAS_ADMIN_PASSWORD in a private terminal with the database environment configured. Run php private/create-admin.php from the project root. Clear the admin variables and sign in with the new account.