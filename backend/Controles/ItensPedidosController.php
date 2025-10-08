<?php
namespace App\Koketsu\Controles;

use App\Koketsu\Models\ItensPedidos;
use App\Koketsu\Database\Database;
use App\Koketsu\Core\View;
use App\Koketsu\Core\Redirect;

class ItensPedidosController {
    public $itenspedidos;
    public $db;
  public function __construct() {
    $this->db = Database::getInstance();
    $this->itenspedidos = new ItensPedidos($this->db);
}
    

// index|

   public function index() {
        $resultado = $this->itenspedidos->buscarItensPedidos();
        return $resultado;
    }   


    public function viewListarItemPedido() {
        $dados = $this->itenspedidos->buscarItensPedidos();
        View::render("itenspedidos/index", ["itempedido" => $dados]);
    }

    public function viewCriarItemPedido() {
        View::render("itenspedidos/create");
    }

 
    public function viewEditarItemPedido($id) {
        $item = $this->itenspedidos->buscarItensPorPedido($id);
        View::render("itenspedidos/edit", ["itempedido" => $item]);
    }

   
    public function viewExcluirItemPedido($id) {
        $item = $this->itenspedidos->buscarItensPorPedido($id);
        View::render("itenspedidos/delete", ["itempedido" => $item]);
    }

    // Métodos auxiliares
    public function atualizarUsuario() {
        echo "Atualizar usuário";
    }

    public function deletarUsuario() {
        echo "Deletar usuário";
    }  
}