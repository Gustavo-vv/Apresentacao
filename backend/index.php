<?php
namespace App\Koketsu;
require_once __DIR__ . '/../vendor/autoload.php';
if (!isset($_SESSION)) {
            session_start();
        }
use App\Koketsu\Rotas\Rotas;
use Bramus\Router\Router;

$router = new Router();
$router->setNamespace('\App\Koketsu\Controles');
$rotas = [ 
            "GET" => [
        // o caminho da URL    o nome do controlle e o metodo do controle 
        //Itens pedidos
        "/itenspedidos" => "ItensPedidosController@index",
        "/itenspedidos/criar" => "ItensPedidosController@viewCriarItemPedido",
        "/itenspedidos/listar/{pagina}" => "ItensPedidosController@viewListarItemPedido",
        "/itenspedidos/editar/{id}" => "ItensPedidosController@viewEditarItemPedido",
        "/itenspedidos/excluir/{id}" => "ItensPedidosController@viewExcluirItemPedido",
        "/itenspedidos/{id}/relatorio/{data1}/{data2}" => "ItensPedidosController@relatorioitenspedidos",
        //Pedidos
        "/pedido" => "PedidosController@index",
        "/pedido/criar" => "PedidosController@viewCriarPedido",
        "/pedido/listar/{pagina}" => "PedidosController@viewListarPedido",
        "/pedido/editar/{id}" => "PedidosController@viewEditarPedido",
        "/pedido/excluir/{id}" => "PedidosController@viewExcluirPedido",
         "/pedido/{id}/relatorio/{data1}/{data2}" => "Pedidos@relatorioPedido",
        //Produtos
        "/produto" => "ProdutosController@index",
        "/produto/criar" => "ProdutosController@viewCriarProduto",
        "/produto/listar/{pagina}" => "ProdutosController@viewlistarProduto",
        "/produto/editar/{id}" => "ProdutosController@viewEditarProduto",
        "/produto/excluir/{id}" => "ProdutosController@viewExcluirProdutos",
        "/produto/{id}/relatorio/{data1}/{data2}" => "ProdutosController@relatorioProduto",
    ],
    "POST" => [
        //itens pedidos
       "/itenspedidos/salvar" => "ItensPedidosController@salvarItemPedido",
       "/itenspedidos/atualizar/{id}" => "ItensPedidosController@atualizarItemPedido",
       "/itenspedidos/deletar/{id}" => "ItensPedidosController@deletarItemPedido",
       //Pedidos
         "/pedido/salvar" => "PedidosController@salvarPedido",
       "/pedido/atualizar/{id}" => "PedidosController@atualizarPedido",
       "/pedido/deletar/{id}" => "PedidosController@deletarPedido",
       //produtos
        "/produto/salvar" => "ProdutosController@salvarProduto",
       "/produto/atualizar/{id}" => "ProdutosController@atualizarProduto",
       "/produto/deletar/{id}" => "ProdutosController@deletarProduto",

            ]
        ];



foreach ($rotas as $metodoHttp => $rota){
    foreach ($rota as $uri => $acao){
        $metodoBramus = strtolower($metodoHttp);
        $router->{$metodoBramus}($uri, $acao);
    }
}

$router->set404(function() {
    header($_SERVER['SERVER_PROTOCOL'] . ' 404 Not Found');
    echo '404, Rota não Encontrada!';
});

$router->run();