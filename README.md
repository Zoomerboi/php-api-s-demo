# API Architecture Assignment (WEB, REST, SOAP)

This project demonstrates WEB, REST, and SOAP architectures using PHP and MySQL.

## INSTALLATION STEPS

1. Folder Setup
   - Copy this entire folder into your XAMPP "htdocs" directory.
   - Rename the folder to: api_demo
   - Final Path should be: C:\xampp\htdocs\api_demo\

2. Database Setup
   - Open phpMyAdmin (http://localhost/phpmyadmin).
   - Create a new database named: api_demo
   - Import the "database.sql" file provided in this folder.

3. Enable SOAP (Required)
   - Open "php.ini" in your XAMPP config.
   - Find ";extension=soap" and remove the semicolon so it becomes "extension=soap".
   - Restart Apache.

---

## HOW TO TEST

Click these links to test each architecture:

1. WEB Client (Standard HTML Form)
   http://localhost/api_demo/web_client.php

2. REST Client (PHP cURL)
   http://localhost/api_demo/rest_client.php

3. SOAP Client (XML Protocol)
   http://localhost/api_demo/soap_client.php
