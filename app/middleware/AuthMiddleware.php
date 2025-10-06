<?php
class AuthMiddleware {
    public static function proteger($role = null) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ?pagina=admin-login');
            exit;
        }
        
        if ($role && $_SESSION['user_role'] !== $role) {
            header('Location: ?pagina=admin-dashboard');
            exit;
        }
    }
}
?>