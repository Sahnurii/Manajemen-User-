<?php
$flashData = Flasher::flash();
?>
<div class="flash-data" data-flashdata='<?= json_encode($flashData); ?>'></div>
<div class="container-fluid">
    <h3 class="text-center mb-4 text-primary">Profil Pengguna</h3>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-body text-center">
                    <img src="<?= BASEURL; ?>/img/undraw_profile_1.svg" class="img-profile rounded-circle mb-3" width="100">
                    <h5><?= htmlspecialchars($data['user']['email']); ?></h5>
                    <p><span class="badge badge-info"><?= htmlspecialchars($data['user']['role']); ?></span></p>
                    <p>Status:
                        <?= $data['user']['is_active'] ? '<span class="badge badge-success">Aktif</span>' : '<span class="badge badge-secondary">Nonaktif</span>'; ?>
                    </p>
                    <p><small>Dibuat: <?= date('d M Y H:i', strtotime($data['user']['created_at'])); ?></small></p>

                    <hr>

                    <h6 class="text-muted">Ubah Password</h6>
                    <form action="<?= BASEURL; ?>/profile/ubah_password" method="POST">
                        <div class="form-group text-left">
                            <label>Password Lama</label>
                            <input type="password" name="old_password" class="form-control" required>
                        </div>
                        <div class="form-group text-left">
                            <label>Password Baru</label>
                            <input type="password" name="new_password" class="form-control" required>
                        </div>
                        <div class="form-group text-left">
                            <label>Konfirmasi Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block mt-3">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
