<div>Sou o index</div>

<?php foreach ($itenspedidos as $itenspedidos): ?>
    <p><?= $itenspedidos['id_itens_pedidos'] ?></p>
    <p><?= $itenspedidos['id_pedido'] ?></p>
    <p><?= $itenspedidos['id_produto'] ?></p>
    <p><?= $itenspedidos['quantidade'] ?></p>
    <p><?= $itenspedidos['preco_unitario'] ?></p>
    <p><?= $itenspedidos['criado_em'] ?></p>
    <p><?= $itenspedidos['atualizado_em'] ?></p>
    <p><?= $itenspedidos['excluido_em'] ?></p>
<?php endforeach; ?>

