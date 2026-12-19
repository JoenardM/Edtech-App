# Deploy PUP LearnIQ to InfinityFree
1. Create hosting account, then a MySQL database (note host sqlXXX.infinityfree.com, db name, username, password).
2. Edit htdocs/learniq-app/.env: APP_URL, DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD.
3. FTP (FileZilla) the CONTENTS of the htdocs folder into your account's /htdocs folder (delete the default index.html first).
4. Visit https://yoursite/install.php, enter INSTALL_KEY from learniq-app/.env, create the dean account.
5. DELETE install.php. Open the site and log in.
