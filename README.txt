Instructions to run:
1. Put the project in your PHP webserver root (for example XAMPP -> htdocs/hotel_website).
2. Create MySQL database and import database/db_hotel.sql.
   - Before importing, replace {PASSWORD_PLACEHOLDER} in the SQL with an actual password hash.
   - Example to generate hash in PHP: <?php echo password_hash('admin123', PASSWORD_DEFAULT); ?>
3. Update includes/config.php database credentials.
4. Ensure images/hero.jpg, room1.jpg, room2.jpg, room3.jpg, logo.png are added to the images/ folder.
5. Open http://localhost/hotel_website/ in your browser.
