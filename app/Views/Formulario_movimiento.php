<?= $this->extend('layouts/main') ?>
<?= $this->section('contenido') ?>

<h2>Editar movimiento de stock</h2>

<form method="post" action="<?= base_url('movimientos/modificar') ?>">
    <input type="hidden" name="txt_id" value="<?= $movimiento['id'] ?>">

    <label>ID Producto:</label>
    <input type="number" name="txt_product_id" value="<?= $movimiento['product_id'] ?>" required>

    <label>Fecha del movimiento:</label>
    <input type="datetime-local" name="txt_movement_date" value="<?= date('Y-m-d\TH:i', strtotime($movimiento['movement_date'])) ?>" required>

    <label>Razón:</label>
    <input type="text" name="txt_reason" value="<?= $movimiento['reason'] ?>" required>

    <label>Cambio en cantidad:</label>
    <input type="number" name="txt_qty_change" value="<?= $movimiento['qty_change'] ?>" required>

    <label>Tipo de referencia:</label>
    <input type="text" name="txt_ref_type" value="<?= $movimiento['ref_type'] ?>">

    <label>ID de referencia:</label>
    <input type="number" name="txt_ref_id" value="<?= $movimiento['ref_id'] ?>">

    <label>Nota:</label>
    <textarea name="txt_note"><?= $movimiento['note'] ?></textarea>

    <button type="submit">Actualizar movimiento</button>
</form>

<?= $this->endSection() ?>