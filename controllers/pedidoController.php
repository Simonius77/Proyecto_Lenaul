
<?php

require_once __DIR__ . '/../models/PedidoDAO.php';

class pedidoController
{
    private function iniciarSesion()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function obtenerPedidoDelUsuario(int $pedidoId)
    {
        $this->iniciarSesion();

        if (empty($_SESSION['usuario_id'])) {
            return null;
        }

        $pedido = PedidoDAO::getById($pedidoId);

        if (
            !$pedido ||
            (int) $pedido->getUsuario_id() !== (int) $_SESSION['usuario_id']
        ) {
            return null;
        }

        return $pedido;
    }

    // Crear el pedido y mostrar las opciones de pago.
    public function confirmar()
    {
        $this->iniciarSesion();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . url . '?controller=carrito&action=index');
            exit;
        }

        if (empty($_SESSION['usuario_id'])) {
            $_SESSION['error'] = 'Debes iniciar sesión para confirmar tu pedido.';

            header('Location: ' . url . '?controller=usuario&action=login');
            exit;
        }

        $carrito = $_SESSION['carrito'] ?? [];

        if (!is_array($carrito) || empty($carrito)) {
            $_SESSION['error'] = 'Tu carrito está vacío.';

            header('Location: ' . url . '?controller=carrito&action=index');
            exit;
        }

        try {
            $usuarioId = (int) $_SESSION['usuario_id'];
            $descuento = $_SESSION['descuento'] ?? null;

            $pedidoId = PedidoDAO::crearDesdeCarrito(
                $usuarioId,
                $carrito,
                $descuento
            );

            // Vaciar el carrito después de guardar correctamente el pedido.
            $_SESSION['carrito'] = [];
            unset($_SESSION['descuento']);

            $_SESSION['pedido_id'] = $pedidoId;

            header(
                'Location: ' . url .
                '?controller=pedido&action=opciones&id=' . $pedidoId
            );
            exit;

        } catch (InvalidArgumentException $e) {
            error_log('Error de validación del pedido: ' . $e->getMessage());

            $_SESSION['error'] = $e->getMessage();

            header('Location: ' . url . '?controller=carrito&action=index');
            exit;

        } catch (Throwable $e) {
            error_log('Error al crear el pedido: ' . $e->getMessage());

            $_SESSION['error'] = 'No se ha podido registrar el pedido. Inténtalo de nuevo.';

            header('Location: ' . url . '?controller=carrito&action=index');
            exit;
        }
    }

    // Mostrar las opciones de pago.
    public function opciones()
    {
        $this->iniciarSesion();

        $pedidoId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$pedidoId) {
            header('Location: ' . url . '?controller=usuario&action=panel');
            exit;
        }

        $pedido = $this->obtenerPedidoDelUsuario((int) $pedidoId);

        if (!$pedido) {
            $_SESSION['error'] = 'No se ha encontrado el pedido.';

            header('Location: ' . url . '?controller=usuario&action=panel');
            exit;
        }

        $view = __DIR__ . '/../views/pedido/opcionesPago.php';

        require __DIR__ . '/../views/main.php';
    }

    // Simular el pago desde las opciones o desde el panel de usuario.
    public function pagar()
    {
        $this->iniciarSesion();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . url . '?controller=usuario&action=panel');
            exit;
        }

        $pedidoId = filter_input(INPUT_POST, 'pedido_id', FILTER_VALIDATE_INT);

        if (!$pedidoId || $pedidoId <= 0) {
            $_SESSION['error'] = 'El identificador del pedido no es válido.';

            header('Location: ' . url . '?controller=usuario&action=panel');
            exit;
        }

        $pedido = $this->obtenerPedidoDelUsuario((int) $pedidoId);

        if (!$pedido) {
            $_SESSION['error'] = 'No se ha encontrado el pedido.';

            header('Location: ' . url . '?controller=usuario&action=panel');
            exit;
        }

        // Comprobar que el pedido todavía está pendiente de pago.
        if (
            $pedido->getEstado() !== 'pendiente' ||
            $pedido->getEstado_pago() !== 'pendiente'
        ) {
            $_SESSION['error'] = 'Este pedido ya no está pendiente de pago.';

            header('Location: ' . url . '?controller=usuario&action=panel');
            exit;
        }

        // Actualizar el pedido mediante el DAO.
        if (
            PedidoDAO::marcarComoPagado(
                (int) $pedidoId,
                (int) $_SESSION['usuario_id']
            )
        ) {
            $_SESSION['success'] = '¡Pago simulado correctamente! Tu pedido está pagado.';
        } else {
            $_SESSION['error'] = 'No se ha podido actualizar el estado del pago.';
        }

        // Volver al panel para mostrar el estado actualizado.
        header('Location: ' . url . '?controller=usuario&action=panel');
        exit;
    }

    // Continuar sin pagar: el pedido permanece pendiente.
    public function continuar()
    {
        $this->iniciarSesion();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . url . '?controller=usuario&action=panel');
            exit;
        }

        $pedidoId = filter_input(INPUT_POST, 'pedido_id', FILTER_VALIDATE_INT);

        if (!$pedidoId || $pedidoId <= 0) {
            header('Location: ' . url . '?controller=usuario&action=panel');
            exit;
        }

        $pedido = $this->obtenerPedidoDelUsuario((int) $pedidoId);

        if (!$pedido) {
            $_SESSION['error'] = 'No se ha encontrado el pedido.';

            header('Location: ' . url . '?controller=usuario&action=panel');
            exit;
        }

        $_SESSION['success'] = 'Tu pedido se ha guardado como pendiente de pago.';

        header('Location: ' . url . '?controller=usuario&action=panel');
        exit;
    }


    // API para que el administrador pueda consultar todos los pedidos.
    public function api()
    {
        $this->iniciarSesion();

        header('Content-Type: application/json; charset=utf-8');

        // Comprobar que el usuario es administrador.
        if (
            !isset($_SESSION['usuario_rol']) ||
            $_SESSION['usuario_rol'] !== 'admin'
        ) {
            http_response_code(403);

            echo json_encode([
                'success' => false,
                'mensaje' => 'No tienes permisos para consultar los pedidos.'
            ]);

            exit;
        }

        $funcion = $_GET['funcion'] ?? '';

        try {

            if ($funcion === 'todos') {

                $pedidos = PedidoDAO::getAll();
                $resultado = [];

                foreach ($pedidos as $pedido) {

                    $resultado[] = [
                        'id' => $pedido->getId(),
                        'usuario_id' => $pedido->getUsuario_id(),
                        'fecha_pedido' => $pedido->getFecha_pedido(),
                        'subtotal' => $pedido->getSubtotal(),
                        'descuento' => $pedido->getDescuento(),
                        'iva' => $pedido->getIva(),
                        'total' => $pedido->getTotal(),
                        'estado' => $pedido->getEstado(),
                        'metodo_pago' => $pedido->getMetodo_pago(),
                        'estado_pago' => $pedido->getEstado_pago()
                    ];
                }

                echo json_encode([
                    'success' => true,
                    'pedidos' => $resultado
                ]);

                exit;
            }

            http_response_code(400);

            echo json_encode([
                'success' => false,
                'mensaje' => 'La operación solicitada no existe.'
            ]);

            exit;

        } catch (Throwable $e) {

            error_log('Error en API de pedidos: ' . $e->getMessage());

            http_response_code(500);

            echo json_encode([
                'success' => false,
                'mensaje' => 'No se pudieron cargar los pedidos.'
            ]);

            exit;
        }
    }

}
