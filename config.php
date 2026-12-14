<?php
/**
 * ملف الإعدادات العام — اضبط قيم قاعدة البيانات هنا عند النشر.
 * Production-ready config for shared hosting & local dev.
 */

declare(strict_types=1);

/* ------------------------------------------------------------------ */
/* إعدادات قاعدة البيانات                                              */
/* ------------------------------------------------------------------ */
define('DB_HOST', 'localhost');        // على الاستضافة المشتركة غالبًا localhost
define('DB_PORT', 3306);
define('DB_NAME', 'daman_site');
define('DB_USER', 'root');
define('DB_PASS', 'RootPass');
define('DB_CHARSET', 'utf8mb4');

/* ------------------------------------------------------------------ */
/* إعدادات الموقع                                                      */
/* ------------------------------------------------------------------ */
// الرابط الأساسي للموقع بدون شرطة مائلة في النهاية. مثال: https://example.gov.sa
define('BASE_URL', 'http://localhost:8080/Daman-Site');

// مسار الجذر الفعلي للملفات على القرص
define('ROOT_PATH', __DIR__);

/* ------------------------------------------------------------------ */
/* المسارات — تُعرَّف هنا فقط                                          */
/* قاعدة البيانات تخزّن اسم الملف وحده (مثل 20261103-ab12.jpg)،         */
/* ويُبنى المسار الكامل من هذه الإعدادات حسب نوع المحتوى.              */
/* ------------------------------------------------------------------ */

// جذر مجلد الرفع على القرص، ورابطه النسبي بالنسبة إلى BASE_URL
define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('UPLOAD_URL', 'uploads');
define('UPLOAD_MAX_SIZE', 100 * 1024 * 1024); // 100MB

// مجلد كل نوع محتوى داخل مجلد الرفع (النوع => المجلد)
const UPLOAD_DIRS = [
    'slider'     => 'slider',    // صور السلايدر
    'news'       => 'news',      // صور الأخبار
    'products'   => 'products',  // صور المنتجات
    'projects'   => 'projects',  // صور المشاريع المستهدفة
    'sections'   => 'sections',  // صور فقرات الصفحات (ومنها كلمة المدير العام)
    'board'      => 'team',      // صور أعضاء مجلس الإدارة
    'executives' => 'team',      // صور الإدارة التنفيذية
    'links'      => 'links',     // شعارات المواقع الهامة
    'reports'    => 'reports',   // ملفات التقارير السنوية (PDF)
    'brand'      => 'img',       // الشعاران والأيقونتان (تُدار من صفحة الإعدادات)
];

// مجلد الأصول الثابتة (CSS/JS/صور) بالنسبة إلى BASE_URL
define('ASSETS_URL', 'assets');

// مجلد الصور البديلة (تُعرض عند عدم وجود صورة) داخل الأصول
define('DEFAULT_IMG_DIR', 'img');

// ملاحظة: الشعاران والأيقونتان والنمط الافتراضي في جدول settings
// (logo_light, logo_dark, favicon, apple_touch_icon, default_theme)
// ويُغيَّرون من صفحة «إعدادات الموقع» في لوحة التحكم.

/* ------------------------------------------------------------------ */
/* البيئة: development | production                                    */
/* ------------------------------------------------------------------ */
define('APP_ENV', 'development');

if (APP_ENV === 'production') {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED);
} else {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}
ini_set('log_errors', '1');
ini_set('error_log', ROOT_PATH . '/logs/php-error.log');

/* المنطقة الزمنية */
date_default_timezone_set('Asia/Riyadh');

/* جلسة آمنة */
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => APP_ENV === 'production',
]);
