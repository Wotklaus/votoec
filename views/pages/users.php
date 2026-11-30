<?php

declare(strict_types=1);

/** @var list<\VotoEC\Models\DTO\UserDTO> $users */
/** @var array{id: int, name: string, role: string} $currentUser viene del layout */

$errors = $_SESSION['errors'] ?? [];
$success = $_SESSION['success'] ?? null;
unset($_SESSION['errors'], $_SESSION['success']);

$currentUserId = (int) $currentUser['id'];

$roleLabels = [
    'admin' => 'Administrador',
    'voter' => 'Votante',
];
$timezone = new DateTimeZone('America/Guayaquil');
?>
<h1>Usuarios</h1>

<?php if ($success !== null): ?>
    <div class="alert alert-success"><?= e($success) ?></div>
<?php endif; ?>

<?php foreach ($errors as $error): ?>
    <div class="alert alert-danger"><?= e($error) ?></div>
<?php endforeach; ?>

<?php if ($users === []): ?>
    <div class="alert alert-info">No hay usuarios registrados.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Fecha de registro</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= e((string) $user->id) ?></td>
                    <td><?= e($user->name) ?></td>
                    <td><?= e($user->email) ?></td>
                    <td><?= e($roleLabels[$user->role] ?? $user->role) ?></td>
                    <td>
                        <?php if ($user->active): ?>
                            <span class="badge text-bg-success">Activo</span>
                        <?php else: ?>
                            <span class="badge text-bg-secondary">Inactivo</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($user->createdAt->setTimezone($timezone)->format('d/m/Y H:i')) ?></td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="?page=user-edit&amp;id=<?= e((string) $user->id) ?>"
                               class="btn btn-warning btn-sm" title="Editar" aria-label="Editar">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <?php if ($user->id === $currentUserId): ?>
                                <span class="badge text-bg-info align-self-center">Tú</span>
                            <?php elseif ($user->active): ?>
                                <form method="post" action="?page=user-deactivate">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= e((string) $user->id) ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" title="Desactivar" aria-label="Desactivar">
                                        <i class="bi bi-person-x"></i>
                                    </button>
                                </form>
                            <?php else: ?>
                                <form method="post" action="?page=user-activate">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="id" value="<?= e((string) $user->id) ?>">
                                    <button type="submit" class="btn btn-success btn-sm" title="Activar" aria-label="Activar">
                                        <i class="bi bi-person-check"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
