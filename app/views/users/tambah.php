<?php
$flashData = Flasher::flash();
?>
<div class="flash-data" data-flashdata='<?= json_encode($flashData); ?>'></div>
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="m-0 font-weight-bold">Tambah User Baru</h5>
        </div>
        <div class="card-body">
            <form action="<?= BASEURL; ?>/users/tambah" method="POST">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <select name="role" class="form-control" required>
                        <option value="">-- Pilih Role --</option>
                        <?php if (hasRole(['superadmin'])): ?>
                            <!-- <option value="superadmin">Superadmin</option> -->
                            <option value="admin">Admin</option>
                        <?php endif; ?>
                        <option value="operator">Operator</option>
                        <option value="validator">Validator</option>
                    </select>
                </div>

                <div class="form-group form-check">
                    <input type="checkbox" name="is_active" class="form-check-input" id="active">
                    <label for="active" class="form-check-label">Aktif</label>
                </div>

                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="<?= BASEURL; ?>/users" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>