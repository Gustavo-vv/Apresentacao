<div>Sou o index</div>

<?php foreach ($pedidos as $pedidos): ?>
    <p><?= $pedidos['id_pedido'] ?></p>
    <p><?= $pedidos['id_cliente'] ?></p>
    <p><?= $pedidos['data_pedido'] ?></p>
    <p><?= $pedidos['total_pedido'] ?></p>
    <p><?= $pedidos['status_pedido'] ?></p>
    <p><?= $pedidos['criado_em'] ?></p>
    <p><?= $pedidos['atualizado_em'] ?></p>
    <p><?= $pedidos['excluido_em'] ?></p>
<?php endforeach; ?>
