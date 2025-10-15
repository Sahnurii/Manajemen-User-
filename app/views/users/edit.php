<?php
$flashData = Flasher::flash();
?>
<div class="flash-data" data-flashdata='<?= json_encode($flashData); ?>'></div>
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header bg-warning text-white">
            <h5 class="m-0 font-weight-bold">Edit User</h5>
        </div>
        <div class="card-body">
            <form action="<?= BASEURL; ?>/users/edit/<?= $data['user']['user_id']; ?>" method="POST">
                <input type="hidden" name="user_id" value="<?= $data['user']['user_id']; ?>">

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($data['user']['email']); ?>" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Password Baru (Opsional)</label>
                    <input type="password" name="password" class="form-control">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti password</small>
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <?php
                    $currentRole = $_SESSION['role'];
                    $targetUserRole = $data['user']['role'];
                    $editingSelf = ($_SESSION['user_id'] == $data['user']['user_id']);
                    ?>

                        <!-- <select name="role" class="form-control" required>
                            <?php
                            $roles = ['superadmin', 'admin', 'operator', 'validator'];
                            foreach ($roles as $role) {
                                $selected = ($role === $targetUserRole) ? 'selected' : '';
                                echo "<option value='$role' $selected>$role</option>";
                            }
                            ?>
                        </select>  -->
                    <?php if ($currentRole === 'superadmin'): ?>
                        <?php if ($editingSelf): ?>
                            <input type="hidden" name="role" value="superadmin">
                            <input type="text" class="form-control" value="superadmin" readonly>
                            <small class="text-muted d-block">Anda tidak dapat menurunkan role Superadmin Anda sendiri.</small>
                        <?php else: ?>
                            <select name="role" class="form-control" required>
                                <?php
                                $roles = ['admin', 'operator', 'validator'];
                                foreach ($roles as $role) {
                                    $selected = ($role === $targetUserRole) ? 'selected' : '';
                                    echo "<option value='$role' $selected>$role</option>";
                                }
                                ?>
                            </select>
                        <?php endif; ?>


                    <?php elseif ($currentRole === 'admin'): ?>
                        <?php if ($editingSelf): ?>
                            <input type="hidden" name="role" value="admin">
                            <input type="text" class="form-control" value="admin" readonly>
                        <?php else: ?>
                            <select name="role" class="form-control" required>
                                <?php
                                $roles = ['operator', 'validator'];
                                foreach ($roles as $role) {
                                    $selected = ($role === $targetUserRole) ? 'selected' : '';
                                    echo "<option value='$role' $selected>$role</option>";
                                }
                                ?>
                            </select>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <div class="form-group form-check">
                    <?php
                    $editingSelf = ($_SESSION['user_id'] == $data['user']['user_id']);
                    $isChecked = ($data['user']['is_active'] == 1) ? 'checked' : '';
                    ?>

                    <?php if ($editingSelf): ?>
                        <input type="checkbox" class="form-check-input" id="active" <?= $isChecked; ?> disabled>
                        <input type="hidden" name="is_active" value="1">
                        <label for="active" class="form-check-label">Aktif</label>
                        <small class="text-muted d-block">Anda tidak dapat menonaktifkan akun Anda sendiri</small>
                    <?php else: ?>
                        <input type="checkbox" name="is_active" class="form-check-input" id="active" <?= $isChecked; ?>>
                        <label for="active" class="form-check-label">Aktif</label>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-warning">Update</button>
                <a href="<?= BASEURL; ?>/users" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>