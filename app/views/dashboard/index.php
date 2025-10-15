<!-- Begin Page Content -->
<?php $flashData = Flasher::flash();
?>
<div class="flash-data" data-flashdata='<?= json_encode($flashData); ?>'></div>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    </div>

    <div class="alert alert-primary">
        <strong>Halo, <?= htmlspecialchars($data['email']); ?></strong>
        (Role: <?= htmlspecialchars(ucfirst($data['role'])); ?>)
        <br><?= htmlspecialchars($data['subtitle']); ?>
    </div>

    <?php if (in_array($_SESSION['role'], ['superadmin', 'admin'])): ?>
        <div class="row">

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total User</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $data['total_users']; ?></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Akun Aktif</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $data['active_users']; ?></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Akun Nonaktif</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $data['inactive_users']; ?></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Log Aktivitas</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $data['total_logs']; ?></div>
                    </div>
                </div>
            </div>

        </div>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-info">
            <h6 class="m-0 font-weight-bold text-white">Aktivitas Terbaru</h6>
        </div>
        <div class="card-body">
            <?php if (!empty($data['recent_logs'])): ?>
                <ul class="list-group">
                    <?php foreach ($data['recent_logs'] as $log): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><?= htmlspecialchars($log['activity']); ?></span>
                            <span class="badge badge-light"><?= date('d M Y H:i', strtotime($log['created_at'])); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-muted text-center">Belum ada aktivitas yang tercatat.</p>
            <?php endif; ?>
        </div>
    </div>
    <?php if (in_array($_SESSION['role'], ['superadmin', 'admin'])): ?>
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-gradient-success">
                <h6 class="m-0 font-weight-bold text-white">Distribusi Role User</h6>
            </div>
            <div class="card-body">
                <canvas id="roleChart"></canvas>
            </div>
        </div>

        <script src="<?= BASEURL; ?>/vendor/chart.js/Chart.min.js"></script>
        <script>
            const ctx = document.getElementById('roleChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Superadmin', 'Admin', 'Operator', 'Validator'],
                    datasets: [{
                        data: [
                            <?= $data['role_counts']['superadmin']; ?>,
                            <?= $data['role_counts']['admin']; ?>,
                            <?= $data['role_counts']['operator']; ?>,
                            <?= $data['role_counts']['validator']; ?>
                        ],
                        backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e'],
                        borderWidth: 1,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: {
                                    size: 13
                                }
                            }
                        }
                    }
                }
            });
        </script>
    <?php endif; ?>
    <style>
        .list-group-item {
            word-wrap: break-word;
            overflow-wrap: break-word;
            white-space: normal;
        }

        @media (max-width: 576px) {
            .list-group-item {
                flex-direction: column;
                align-items: flex-start !important;
                text-align: left;
            }

            .list-group-item .badge {
                margin-top: 4px;
                align-self: flex-end;
            }
        }
    </style>
</div>
</div>
<!-- /.container-fluid -->