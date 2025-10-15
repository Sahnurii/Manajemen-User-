<?php
$flashData = Flasher::flash();

$no = 1;
?>
<div class="flash-data" data-flashdata='<?= json_encode($flashData); ?>'></div>
<div class="container-fluid">

    <div class="card card-info">
        <div class="card-header bg-gradient-primary">
            <h3 class="card-title text-center text-white">Manajemen Users</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <?php if (hasRole(['superadmin', 'admin'])): ?>
                    <div class="mb-3">
                        <a href="<?= BASEURL; ?>/users/tambah" class="btn btn-primary">
                            <i class="fa fa-plus"></i> Tambah User
                        </a>
                    </div>
                <?php endif; ?>
                <table id="dataTable" class="table table-bordered table-hover">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['users'] as $user): ?>
                            <tr class="text-center">
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($user['email']); ?></td>
                                <td><?= htmlspecialchars($user['role']); ?></td>
                                <td class="text-center">
                                    <?php if ($user['is_active'] == 1): ?>
                                        <span class="badge badge-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="<?= BASEURL; ?>/users/toggle/<?= $user['user_id']; ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-sync"></i> Ubah Status
                                    </a>
                                    <a href="<?= BASEURL; ?>/users/edit/<?= $user['user_id']; ?>" class="btn btn-warning btn-sm">
                                        <i class="fa fa-edit"></i> Edit
                                    </a>
                                    <?php if (hasRole(['superadmin','admin'])): ?>
                                        <a href="<?= BASEURL; ?>/users/hapus/<?= $user['user_id']; ?>" class="btn btn-danger btn-sm tombol-hapus">
                                            <i class="fa fa-trash"></i> Hapus
                                        </a>
                                    <?php endif; ?>

                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>