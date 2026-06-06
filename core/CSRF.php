<?php
class CSRF {
    public static function generateToken(): string {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        // التعديل هنا: إذا كان التوكن موجوداً، لا تنشئ واحداً جديداً، استخدم القديم
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function validateToken(string $token): bool {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        // التحقق من وجود التوكن ومطابقته
        if (empty($_SESSION['csrf_token'])) return false;
        
        $isValid = hash_equals($_SESSION['csrf_token'], $token);
        
        // اختياري: إذا أردت مسح التوكن بعد استخدامه لزيادة الأمان، افعل ذلك هنا
        // لكن حالياً نتركه كما هو ليعمل نظامك بسلاسة
        return $isValid;
    }
}