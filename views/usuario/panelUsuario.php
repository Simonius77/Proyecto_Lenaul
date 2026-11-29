
<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-9">

            <!-- Cabecera del panel -->
            <div class="text-center mb-5">
                <h2 class="fw-bold">
                    ¡Bienvenido/a,
                    <?= htmlspecialchars($usuario->getNombre(), ENT_QUOTES, 'UTF-8') ?>!
                </h2>

                <p class="text-muted">
                    Este es tu espacio personal en Lenault.
                </p>
            </div>

            <!-- Mensajes de éxito y error -->
            <?php if (!empty($_SESSION['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8') ?>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Cerrar"></button>
                </div>

                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"
                            aria-label="Cerrar"></button>
                </div>

                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <div class="row g-4">

                <!-- Información personal -->
                <div class="col-md-7">

                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body p-4">

                            <h4 class="mb-4">
                                <i class="bi bi-person-circle me-2"></i>
                                Mis datos
                            </h4>

                            <div class="mb-3">
                                <label class="text-muted small">Nombre</label>
                                <p class="fw-semibold">
                                    <?= htmlspecialchars($usuario->getNombre(), ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>

                            <div class="mb-3">
                                <label class="text-muted small">Correo electrónico</label>
                                <p class="fw-semibold">
                                    <?= htmlspecialchars($usuario->getEmail(), ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>

                            <div class="mb-3">
                                <label class="text-muted small">Teléfono</label>
                                <p class="fw-semibold">
                                    <?= htmlspecialchars($usuario->getTelefono() ?? 'No indicado', ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>

                            <div class="mb-3">
                                <label class="text-muted small">Dirección</label>
                                <p class="fw-semibold">
                                    <?= htmlspecialchars($usuario->getDireccion() ?? 'No indicada', ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>

                            <div class="mb-3">
                                <label class="text-muted small">Fecha de nacimiento</label>
                                <p class="fw-semibold">
                                    <?= htmlspecialchars($usuario->getFecha_nacimiento() ?? 'No indicada', ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>

                            <div>
                                <label class="text-muted small">Fecha de registro</label>
                                <p class="fw-semibold">
                                    <?= htmlspecialchars($usuario->getFecha_registro() ?? 'No disponible', ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>

                        </div>
                    </div>

                </div>

                <!-- Opciones del usuario -->
                <div class="col-md-5">

                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-body p-4">

                            <h4 class="mb-3">
                                Mi cuenta
                            </h4>

                            <p class="text-muted">
                                Desde aquí podrás gestionar tu cuenta.
                            </p>

                            <div class="d-grid gap-3">

                                <a href="?controller=home&action=index"
                                   class="btn btn-outline-dark">
                                    <i class="bi bi-house me-2"></i>
                                    Volver al inicio
                                </a>

                                <a href="?controller=carta&action=index"
                                   class="btn btn-outline-dark">
                                    <i class="bi bi-card-list me-2"></i>
                                    Ver nuestra carta
                                </a>

                            </div>

                        </div>
                    </div>

                    <!-- Cerrar sesión -->
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">

                            <h5 class="mb-3">Cerrar sesión</h5>

                            <p class="text-muted">
                                ¿Has terminado? Puedes salir de tu cuenta.
                            </p>

                            <div class="d-grid">
                                <a href="?controller=usuario&action=logout"
                                   class="btn btn-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    Cerrar sesión
                                </a>
                            </div>

                        </div>
                    </div>

                </div>

            </div>

            <!-- Mis pedidos -->
            <div class="card shadow-sm border-0 mt-4">
                <div class="card-body p-4">

                    <h4 class="mb-4">
                        <i class="bi bi-receipt me-2"></i>
                        Mis pedidos
                    </h4>

                    <?php if (empty($pedidos)): ?>

                        <div class="text-center py-4">

                            <i class="bi bi-bag-x display-4 text-muted"></i>

                            <p class="text-muted mt-3 mb-3">
                                Todavía no has realizado ningún pedido.
                            </p>

                            <a href="?controller=carta&action=index"
                               class="btn btn-outline-dark">
                                Ver nuestra carta
                            </a>

                        </div>

                    <?php else: ?>

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead class="table-light">
                                    <tr>
                                        <th>N.º pedido</th>
                                        <th>Fecha</th>
                                        <th>Estado</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php foreach ($pedidos as $pedido): ?>

                                        <?php
                                        $estado = strtolower(trim($pedido->getEstado()));

                                        $clasesEstado = [
                                            'pendiente' => 'bg-warning text-dark',
                                            'pagado' => 'bg-success',
                                            'confirmado' => 'bg-info text-dark',
                                            'en_preparacion' => 'bg-primary',
                                            'en preparación' => 'bg-primary',
                                            'enviado' => 'bg-primary',
                                            'entregado' => 'bg-success',
                                            'completado' => 'bg-success',
                                            'cancelado' => 'bg-danger'
                                        ];

                                        $claseEstado = $clasesEstado[$estado] ?? 'bg-secondary';

                                        $fechaPedido = $pedido->getFecha_pedido();

                                        $fechaMostrar = $fechaPedido
                                            ? date('d/m/Y H:i', strtotime($fechaPedido))
                                            : 'No disponible';
                                        ?>

                                        <tr>

                                            <!-- Número de pedido -->
                                            <td>
                                                <strong>
                                                    #<?= (int) $pedido->getId() ?>
                                                </strong>
                                            </td>

                                            <!-- Fecha -->
                                            <td>
                                                <?= htmlspecialchars($fechaMostrar, ENT_QUOTES, 'UTF-8') ?>
                                            </td>

                                            <!-- Estado -->
                                            <td>
                                                <span class="badge <?= $claseEstado ?>">
                                                    <?= htmlspecialchars(
                                                        ucfirst(str_replace('_', ' ', $estado)),
                                                        ENT_QUOTES,
                                                        'UTF-8'
                                                    ) ?>
                                                </span>
                                            </td>

                                            <!-- Total -->
                                            <td class="text-end fw-bold">
                                                <?= number_format($pedido->getTotal(), 2, ',', '.') ?> €
                                            </td>

                                            <!-- Acciones -->
                                            <td class="text-center">

                                                <?php if ($estado === 'pendiente'): ?>

                                                    <form
                                                        action="<?= url ?>?controller=pedido&action=pagar"
                                                        method="POST"
                                                        onsubmit="return confirm('¿Quieres realizar el pago simulado de este pedido?');">

                                                        <input
                                                            type="hidden"
                                                            name="pedido_id"
                                                            value="<?= (int) $pedido->getId() ?>">

                                                        <button
                                                            type="submit"
                                                            class="btn btn-success btn-sm">

                                                            <i class="bi bi-credit-card me-1"></i>
                                                            Pagar ahora

                                                        </button>

                                                    </form>

                                                <?php elseif ($estado === 'pagado'): ?>

                                                    <span class="text-success fw-semibold small">
                                                        <i class="bi bi-check-circle me-1"></i>
                                                        Pagado
                                                    </span>

                                                <?php else: ?>

                                                    <span class="text-muted small">—</span>

                                                <?php endif; ?>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                        <p class="text-muted small mb-0 mt-2">
                            Puedes consultar tus pedidos y pagar los que todavía estén pendientes.
                            El pago es una simulación y no supone ningún cobro real.
                        </p>

                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>

</div>
