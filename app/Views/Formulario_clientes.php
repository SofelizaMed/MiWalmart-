<?= $this->extend('layouts/main') ?>
<?= $this->section('contenido') ?>

<h2>Editar cliente</h2>

<form method="post" action="<?= base_url('clientes/modificar') ?>">
    <input type="hidden" name="txt_id" value="<?= $cliente['id'] ?>">

    <label>Nombre:</label>
    <input type="text" name="txt_name" value="<?= $cliente['name'] ?>" required>

    <label>Correo:</label>
    <input type="email" name="txt_email" value="<?= $cliente['email'] ?>" required>

    <label>Teléfono:</label>
    <input type="text" name="txt_phone" value="<?= $cliente['phone'] ?>" required>

    <label>Dirección:</label>
    <input type="text" name="txt_address" value="<?= $cliente['address'] ?>">

    <button type="submit">Actualizar cliente</button>
</form>

<?= $this->endSection() ?>