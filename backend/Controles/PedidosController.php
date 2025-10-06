<?php
namespace App\Koketsu\Controles;

use App\Koketsu\Models\Pedidos;
use App\Koketsu\Database\Database;
use App\Koketsu\Core\View;
use App\Koketsu\Core\Redirect;


class PedidosController {
    public $pedidos;
    public $db;
    public function __construct() {
    $this->db = Database::getInstance();
    $this->pedidos = new Pedidos($this->db);
}

// index|
    public function index(){
        $resultado = $this->pedidos->buscarPedidos();
        return $resultado;
    }   

     public function viewListarPedido(){
        $dados = $this->pedidos->buscarPedidos();
        view::render("pedido/index",["pedido" => $dados]);
    }

     public function viewCriarPedido(){
         view::render("pedido/create");
    }
    public function viewEditarPedido(){
         view::render("pedido/edit");
    }

    public function viewexcluirPedido(){
         view::render("pedido/delete");
    }

     public function atualizarUsuario(){
        echo "Atualizar usuario";
    }
    public function deletarUsuario(){
        echo "Deletar usuario";
    }  

}