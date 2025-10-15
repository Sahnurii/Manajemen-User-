<?php
$flashData = Flasher::flash();

$no = 1;

$currentRole = $_SESSION['role'];
$selectedRole = $_GET['role'] ?? '';
$selectedType = $_GET['type'] ?? '';
$dateFrom = $_GET['from'] ?? '';
$dateTo = $_GET['to'] ?? '';
?>
<div class="flash-data" data-flashdata='<?= json_encode($flashData); ?>'></div>
<div class="container-fluid">

    <div class="card card-info">
        <div class="card-header bg-gradient-primary">
            <h3 class="card-title text-center text-white">Log Aktifitas</h3>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <form method="get" class="mb-3">
                    <div class="row">
                        <div class="col-md-3">
                            <label>Role</label>
                            <select name="role" class="form-control">
                                <option value="">Semua</option>

                                <?php if ($currentRole === 'superadmin'): ?>
                                    <?php foreach (['superadmin', 'admin', 'operator', 'validator'] as $r): ?>
                                        <option value="<?= $r ?>" <?= $selectedRole === $r ? 'selected' : '' ?>>
                                            <?= ucfirst($r) ?>
                                        </option>
                                    <?php endforeach; ?>

                                <?php elseif ($currentRole === 'admin'): ?>
                                    <?php foreach (['admin', 'operator', 'validator'] as $r): ?>
                                        <option value="<?= $r ?>" <?= $selectedRole === $r ? 'selected' : '' ?>>
                                            <?= ucfirst($r) ?>
                                        </option>
                                    <?php endforeach; ?>

                                <?php else: ?>
                                    <option value="<?= $currentRole ?>" selected><?= ucfirst($currentRole) ?></option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label>Jenis Aktivitas</label>
                            <select name="type" class="form-control">
                                <option value="">Semua</option>
                                <?php
                                $types = ['Login', 'Logout', 'Tambah', 'Edit', 'Hapus'];
                                foreach ($types as $t): ?>
                                    <option value="<?= $t ?>" <?= $selectedType === $t ? 'selected' : '' ?>>
                                        <?= $t ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label>Dari</label>
                            <input type="date" name="from" class="form-control" value="<?= htmlspecialchars($dateFrom); ?>">
                        </div>

                        <div class="col-md-2">
                            <label>Sampai</label>
                            <input type="date" name="to" class="form-control" value="<?= htmlspecialchars($dateTo); ?>">
                        </div>

                        <div class="col-md-2 d-flex align-items-end gap-2">
                            <button class="btn btn-primary w-50" type="submit">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <a href="<?= BASEURL; ?>/logs" class="btn btn-secondary w-50">
                                <i class="fas fa-sync-alt"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>

                <table id="dataTable" class="table table-bordered table-hover text-center">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>User</th>
                            <th>Aktivitas</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1;
                        foreach ($data['logs'] as $log): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $log['email'] ?></td>
                                <td><?= $log['activity'] ?></td>
                                <td><?= date('d M Y H:i', strtotime($log['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>