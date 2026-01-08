##  How to Run Locally

### Requirements

- Local by Flywheel installed
- PHP >= 7.4
- MySQL (included with Local)

### Steps

1. **Create a new site in Local by Flywheel**
	- Name the site: **Initial Test Site**
	- Choose **Preferred Environment**
	- WordPress username: **admin**
	- WordPress password: **admin123**
	- WordPress email: **test@test.com**

2. **Replace the wp-content folder**
	- Navigate to Local Sites → Initial Test Site → app → public
	- Replace the **wp-content** folder with the **wp-content** from this zip

3. **Import the database**
	- Open **AdminNeo** or **phpMyAdmin** in Local
	- Import local.sql
     - Execute

4. **Check wp-config.php**
	- Make sure database credentials match Local’s settings:
```php
define('DB_NAME', 'your_db_name');   // usually the Local DB name
define('DB_USER', 'root');
define('DB_PASSWORD', 'root');
define('DB_HOST', 'localhost');
```

5. **Activate the theme**
	- Go to WP Admin → Login (admin | admin123)  → Appearance → Themes → Activate your-theme 

6. **Import ACF JSON (Just in case the ACF has not loaded)**
	- Go to WP Admin → ACF → Tools → **Choose acf file from the zip** - Click **Import JSON** to load all custom field groups 

7. **Reset Permalinks**
	- Go to WP Admin → Settings → Permalinks → Click **Save Changes** - This fixes most 404 errors 

8. **Check the site**
	- Start the site in Local - Visit the local URL: http://initial-test-site.local 

## ⚙️ Notes 

- The **uploads folder** is included for demonstration purposes (small images only) 
- Custom plugins are included in wp-content/plugins/ 
- ACF JSON ensures all field groups are available automatically after syncing 
- Use the login credentials above to access WP Admin 

## 📧 Contact For questions or walkthroughs: 
  - **Email:** geisherbernabe@gmail.com
  - **LinkedIn:** [My LinkedIn](https://linkedin.com/in/geisherbernabe) 

### ✅ Quick Troubleshooting 
- **404 Not Found:** 
1. Make sure siteurl and home in wp_options table match http://initial-test-site.local 
2. Update wp-config.php with:
```php
     define('WP_HOME','http://initial-test-site.local');
     define('WP_SITEURL','http://initial-test-site.local');
```
3. Reset permalinks → **Settings → Permalinks → Save Changes** 
4. Stop and start the site in Local 
5. Hard refresh the browser (Ctrl + F5 / Cmd + Shift + R)
