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

    public function index() {
        $resultado = $this->pedidos->buscarPedidos();
        return $resultado;
    }   
      public function viewListarPedido(){
        $dados = $this->pedidos->paginacao();
        $total = $this->pedidos->totaldePedidos();
        view::render("pedido/index",
        [
        "pedidos"=> $dados['data'],
         "total_pedidos"=> $total[0],
         "total_inativos" => 22,
         "Total_ativos" => 12,
        'paginacao' => $dados
    ]
    );
    }
    
  
    public function viewCriarPedido() {
        View::render("pedidos/create");
    }

  
    public function viewEditarPedido($id) {
        $pedido = $this->pedidos->buscarPedidoPorId($id);
        View::render("pedidos/edit", ["pedido" => $pedido]);
    }

   
    public function viewExcluirPedido($id) {
        $pedido = $this->pedidos->buscarPedidoPorId($id);
        View::render("pedidos/delete", ["pedido" => $pedido]);
    }

    
    public function atualizarUsuario() {
        echo "Atualizar usuário";
    }

    public function deletarUsuario() {
        echo "Deletar usuário";
    }  
}