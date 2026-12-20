# Syria Store

متجر إلكتروني بسيط لهدوم وأحذية أطفال، مكتوب بـ PHP و MySQL.

## التشغيل على XAMPP

1. حط ملفات المشروع في `htdocs`.
2. افتح phpMyAdmin واعمل داتابيز اسمها `syria_store`.
3. اختار الداتابيز واستورد ملف `database.sql`.
4. عدّل `configs/db_connect.php` باسم الداتابيز والمستخدم والباسورد عندك.
5. افتح `http://localhost/syria-store/index.php`.

## حسابات الديمو

| Role | Email | Password |
| --- | --- | --- |
| Admin | admin@syriastore.com | password123 |
| Customer | customer@syriastore.com | password123 |

غيّر الباسوردات دي قبل أي نشر حقيقي.

## ملاحظات

- الصور في `assets/img/` محلية بالكامل، مفيش أي hotlink.
- الدفع Cash on Delivery بس.
- الأسعار بالجنيه المصري من ثابت واحد في `configs/helpers.php`.
