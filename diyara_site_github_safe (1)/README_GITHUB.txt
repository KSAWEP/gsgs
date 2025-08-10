تعليمات رفع المشروع إلى GitHub (آمن)
-----------------------------------

هذا الإصدار مُعدّ للرفع إلى مستودع GitHub بدون ملفات حساسة.

خطوات سريعة:
1. تأكد من أن هذا المجلد يحتوي على الملفات (index.php, admin.php, load.php, save.php, login.php, logout.php, etc.)
2. لا ترفع config.php أو data.json إلى المستودع.
3. عند النشر على السيرفر، انسخ config.example.php إلى config.php ثم عدّل قيمة $ADMIN_PASSWORD_HASH 
   على الخادم بواسطة توليد hash باستخدام PHP CLI:
   php -r "echo password_hash('كلمة_مرور_قوية', PASSWORD_DEFAULT).PHP_EOL;"

4. قم بإنشاء ملف data.json على الخادم (يمكنك نسخ محتوى data.json.example) ومن ثم ضبط صلاحيات الملف
   بحيث يكون قابلاً للكتابة بواسطة خادم الويب (مثلاً chmod 664 أو 664 حسب الخدمة).

5. إذا أردت نشر تلقائي (GitHub Actions) احفظ بيانات النشر (FTP/SFTP) كـ Secrets في إعدادات المستودع.
