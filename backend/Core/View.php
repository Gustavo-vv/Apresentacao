<?php
namespace App\Koketsu\Core;

class View {
    public static function render($nomeView, $dados = []){
        extract($dados);
        require_once __DIR__ . "/backend/Views/templates/partials/header.php";
        require_once __DIR__ . "/backend/Views/templates/{$nomeView}.php";
        require_once __DIR__ . "/backend/Views/templates/partials/footer.php";
    }
}