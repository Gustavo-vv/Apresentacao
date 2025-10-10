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


   public function viewListarItemPedido($pagina){
        $dados = $this->itenspedidos->paginacao($pagina);
        $total = $this->itenspedidos->totalDeItensPedidos();
        View::render("itenspedidos/index",
        [
        "itenspedidos"=> $dados['data'],
         "total_itens_pedidos"=> $total[0],
         "total_inativos" => 22,
         "Total_ativos" => 12,
         'paginacao' => $dados
        ]
        );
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
    public function atualizarItensPedidos() {
        echo "Atualizar usuário";
    }

    public function deletarItensPedidos() {
        echo "Deletar usuário";
    }  
}