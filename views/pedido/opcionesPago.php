
<div class="container py-5">

    <div class="card border-0 shadow rounded-4 mx-auto"
         style="max-width: 650px;">

        <div class="card-body p-5 text-center">

            <i class="fas fa-check-circle text-success fa-4x mb-3"></i>

            <h2 class="fw-bold mb-3">
                ¡Pedido registrado!
            </h2>

            <p class="text-muted">
                Tu pedido número
                <strong>#<?= (int) $pedido->getId() ?></strong>
                se ha guardado correctamente.
            </p>

            <h4 class="fw-bold my-4">
                Total:
                <?= number_format(
                    (float) $pedido->getTotal(),
                    2,
                    ',',
                    '.'
                ) ?> €
            </h4>

            <p class="mb-4">
                ¿Qué deseas hacer ahora?
            </p>

            <div class="d-grid gap-3">

                <!-- PAGAR -->
                <form action="<?= url ?>?controller=pedido&action=pagar"
                      method="POST">

                    <input type="hidden"
                           name="pedido_id"
                           value="<?= (int) $pedido->getId() ?>">

                    <button type="submit"
                            class="btn btn-success btn-lg w-100">

                        <i class="fas fa-credit-card me-2"></i>
                        Pagar ahora
                    </button>

                </form>

                <!-- CONTINUAR SIN PAGAR -->
                <form action="<?= url ?>?controller=pedido&action=continuar"
                      method="POST">

                    <input type="hidden"
                           name="pedido_id"
                           value="<?= (int) $pedido->getId() ?>">

                    <button type="submit"
                            class="btn btn-outline-secondary btn-lg w-100">

                        <i class="fas fa-clock me-2"></i>
                        Continuar sin pagar
                    </button>

                </form>

            </div>

            <p class="small text-muted mt-4 mb-0">
                Esta es una simulación de pago. No se realizará ningún cobro real.
            </p>

        </div>
    </div>
</div>
