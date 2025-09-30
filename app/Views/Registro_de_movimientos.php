<?= $this->extend('layouts/main') ?>
<?= $this->section('contenido') ?>

<h2>MOVIMIENTOS DE STOCK</h2>

<form method="get" action="<?= base_url('movimientos/buscar') ?>">
    <input type="text" name="query" placeholder="Buscar por razón o nota">
    <button type="submit">Buscar</button>
</form>

<a href="<?= base_url('movimientos/formularioNuevo') ?>">
    <button>+ Nuevo movimiento</button>
</a>

<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Producto</th>
            <th>Fecha</th>
            <th>Razón</th>
            <th>Cambio</th>
            <th>Tipo Ref</th>
            <th>ID Ref</th>
            <th>Nota</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($movimientos as $mov): ?>
            <tr>
                <td><?= $mov['id'] ?></td>
                <td><?= $mov['product_id'] ?></td>
                <td><?= $mov['movement_date'] ?></td>
                <td><?= $mov['reason'] ?></td>
                <td><?= $mov['qty_change'] ?></td>
                <td><?= $mov['ref_type'] ?></td>
                <td><?= $mov['ref_id'] ?? '—' ?></td>
                <td><?= $mov['note'] ?></td>
                <td>
                    <a href="<?= base_url('movimientos/editar/' . $mov['id']) ?>">
                        <button style="background-color: blue; color: white;">Editar</button>
                    </a>
                    <a href="<?= base_url('movimientos/eliminar/' . $mov['id']) ?>" onclick="return confirm('¿Eliminar este movimiento?')">
                        <button style="background-color: red; color: white;">Eliminar</button>
                    </a>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>

<?= $this->endSection() ?>