<?php
require_once 'config.php';\n/**
 * ملف تكوين الاتصال بقاعدة البيانات
 * 
 * يحتوي هذا الملف على بيانات الاتصال بقاعدة البيانات
 * يتم استدعاؤه في جميع ملفات التعامل مع قاعدة البيانات
 */

// بيانات الاتصال بقاعدة البيانات
define('DB_HOST', 'localhost'); // اسم المضيف
define('DB_USER', 'root');      // اسم المستخدم
define('DB_PASS', '');          // كلمة المرور
define('DB_NAME', 'association_db'); // اسم قاعدة البيانات

// محاولة الاتصال بقاعدة البيانات
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // التحقق من وجود خطأ في الاتصال
    if ($conn->connect_error) {
        throw new Exception("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
    }
    
    // ضبط اتصال قاعدة البيانات لدعم الأحرف العربية
    $conn->set_charset("utf8");
} catch (Exception $e) {
    // معالجة خطأ الاتصال
    die("خطأ في الاتصال: " . $e->getMessage());
} 