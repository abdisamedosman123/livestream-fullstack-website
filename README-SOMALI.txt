STREAMLY — HABKA RAKIBIDDA (XAMPP / WINDOWS)
=============================================

MUHIIM:
Mashruucan waa starter project shaqaynaya oo leh homepage, register, login,
logout, channel search/filter, follow/unfollow, iyo dashboard.
Ma aha weli live-video server. Live streaming dhab ah waxaa loo baahan yahay
media server sida MediaMTX iyo OBS Studio, waxaana la sii dhisi doonaa marka
website-kan aasaaskiisu shaqeeyo.

1. MEESHA SAXDA AH
------------------
1. XAMPP Control Panel ka bilow Apache iyo MySQL.
2. Fur C:\xampp\htdocs\
3. ZIP-kan ka soo saar folder la yiraahdo "streamly", si aad u hesho:
   C:\xampp\htdocs\streamly\index.php
   C:\xampp\htdocs\streamly\register.php
   C:\xampp\htdocs\streamly\includes\db.php

Ha ka soo saarin ZIP-ka gudaha folder kale oo dheeraad ah. Hubi inuusan noqon:
C:\xampp\htdocs\streamly\streamly\index.php

2. DATABASE-KA
--------------
1. Fur http://localhost/phpmyadmin/
2. Guji tab-ka SQL.
3. Fur setup.sql gudaha folder-ka mashruuca, copy garee dhammaan qoraalka,
   ku dheji SQL tab-ka, kadib guji Go.
   setup.sql wuxuu abuuraa streamly_db iyo tables-ka loo baahan yahay.
   Wuxuu isticmaalaa CREATE TABLE IF NOT EXISTS iyo INSERT IGNORE si uusan
   ula kac u tirtirin tables ama xog hore u jirtay.

Haddii streamly_db hore u jiray, ha tirtirin. Setup-ku wuxuu isku dayayaa
inuu ku daro tables/kanallo maqan.

3. DATABASE CONNECTION
----------------------
Fur includes\db.php. Default-ka waa:
Host: localhost
Database: streamly_db
Username: root
Password: (madhan)

Haddii MySQL root password leeyahay, ku qor $dbPassword.

4. FUR WEBSITE-KA
-----------------
http://localhost/streamly/

Haddii Not Found:
- Hubi in index.php uu si toos ah ugu jiro C:\xampp\htdocs\streamly\
- Hubi inuusan ku jirin C:\xampp\htdocs\streamly\streamly\
- Tijaabi http://localhost/
- Hubi in Apache uu Running yahay XAMPP Control Panel.

5. Tijaabi
----------
- Guji Create account oo samee account.
- Login samee.
- Guji Follow channel.
- Guji Following si aad u aragto channels-ka aad raacday.
- Unfollow ku tijaabi dashboard-ka ama homepage-ka.
- Refresh samee; follows-ku waxay ku kaydsan yihiin MySQL.

6. HADDII AAD ARAGTO QALAD
--------------------------
Fariinta qaladka si buuxda ii soo dir. Ha tirtirin MySQL data folder-kaaga.
Ha ku kaydin passwords dhab ah ama xog sir ah meel dadweyne.

FAYLASHA
--------
index.php              Homepage + channel listing/search
register.php           Account creation with password hashing
login.php              Login
logout.php             Logout (POST + CSRF)
follow.php             Follow/unfollow database action
dashboard.php           User's followed channels
includes/db.php         PDO MySQL connection
includes/bootstrap.php  Session, helpers, CSRF
includes/header.php     Shared navigation
includes/footer.php     Shared footer
setup.sql               Database and sample channels
css/style.css           Responsive dark UI
js/app.js               Mobile navigation
