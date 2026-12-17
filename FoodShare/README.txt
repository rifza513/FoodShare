FOODSHARE WEBSITE - SETUP

1. Extract the FoodShare folder into C:\XAMPP\htdocs\
   The final path should be C:\XAMPP\htdocs\FoodShare\index.html

2. Open C:\XAMPP\htdocs\FoodShare\api\db_connect.php in Notepad.
   Replace YOUR_ORACLE_PASSWORD with your Oracle SYSTEM password locally.
   Do not share this file or password.

3. Start Apache in XAMPP. Oracle XE and its listener must also be running.

4. Open:
   http://localhost/FoodShare/

IMPORTANT DATABASE NOTES
- This starter app uses the 20 table names and columns transcribed from the supplied Word document.
- It does not create, alter, or delete database tables.
- Primary key values must be supplied manually because no sequences/triggers were specified in the document.
- Foreign key values must refer to existing parent records.
- Date inputs are sent as YYYY-MM-DD; Oracle may require date conversion depending on your column/session NLS settings. If date insertion fails, we will adapt the API to your Oracle date format.
- The Word document shows columns and primary keys, but does not fully specify foreign-key constraints, sequences, defaults, or business rules. Validate those in Oracle before production use.
- This starter supports listing, counting, and inserting records. It intentionally does not provide update/delete actions.
- For public deployment, do NOT use SYSTEM credentials. Create a restricted FoodShare database account and secure the API.
- The local Apache site is not the same as the Netlify-hosted site. Public hosting requires deploying the PHP API to a server reachable by the frontend.
