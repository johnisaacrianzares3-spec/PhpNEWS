URBANPULSE PHP SETUP (XAMPP)

1. Copy the UrbanPulse_PHP folder into your XAMPP htdocs folder.
2. Start Apache and MySQL in XAMPP.
3. In phpMyAdmin, import your main database file first:
   - urbanpulse_db (1).sql
4. After that, import this patch file from the project folder:
   - urbanpulse_pulse_patch.sql
5. Open these files and make sure the DB name matches your setup:
   - db.php
   Default is already set to urbanpulse_db, root user, blank password for normal XAMPP.
6. Visit:
   http://localhost/UrbanPulse_PHP/home.php

WHAT NOW USES THE DATABASE
- alerts-feed.php reads from pulse_alerts if the table exists
- transcript-feed.php reads from article_transcripts if the table exists
- if the new tables are missing, the site falls back to the built-in demo content

WHAT WAS MATCHED TO YOUR REAL SQL
- existing DB name: urbanpulse_db
- existing tables found: article_submissions, comments, comment_likes, reactions, users
- added DB-ready features: pulse_alerts and article_transcripts
- included one transcript/alert based on your approved sports article: KayoBahala eliminates Kira Seira

NOTE ABOUT PUSH NOTIFICATIONS
- Browser notifications work on localhost while the page is open and permission is allowed.
- Full background push for all devices usually needs HTTPS and a production push service.
