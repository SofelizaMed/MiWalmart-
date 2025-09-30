<?= $this->extend('layouts/main') ?>
<?= $this->section('contenido') ?>

<h2>Nuevo movimiento de stock</h2>

<form method="post" action="<?= base_url('movimientos/guardar') ?>">
    <label>ID Producto:</label>
    <input type="number" name="txt_product_id" required>

    <label>Fecha del movimiento:</label>
    <input type="datetime-local" name="txt_movement_date" required>

    <label>Razón:</label>
    <input type="text" name="txt_reason" required>

    <label>Cambio en cantidad:</label>
    <input type="number" name="txt_qty_change" required>

    <label>Tipo de referencia:</label>
    <input type="text" name="txt_ref_type">

    <label>ID de referencia:</label>
    <input type="number" name="txt_ref_id">

    <label>Nota:</label>
    <textarea name="txt_note"></textarea>

    <button type="submit">Guardar movimiento</button>
</form>

<?= $this->endSection() ?>