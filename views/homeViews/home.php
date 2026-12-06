<!-- Página home -->

<!-- Banner Principal -->
<div class="container-fluid p-0 mb-5">
    <img
        src="<?= htmlspecialchars(url . 'Imagenes/banner_home.webp', ENT_QUOTES, 'UTF-8') ?>"
        alt="Banner Lenault"
        class="img-fluid w-100"
        style="height: 400px; object-fit: cover;"
    >
</div>
<!-- Sección de pasos del pedido -->
    <section class="seccion-pasos">

        <div class="container-fluid">

            <div class="row pasos-superiores">

                <div class="col-12 col-md-3 paso">
                    <h2>Selecciona tu bebida <span>›</span></h2>
                </div>

                <div class="col-12 col-md-3 paso">
                    <h2>Selecciona los platos <span>›</span></h2>
                </div>

                <div class="col-12 col-md-3 paso">
                    <h2>Selecciona el postre <span>›</span></h2>
                </div>

                <div class="col-12 col-md-3 paso">
                    <h2>Confirma tu pedido <span>›</span></h2>
                </div>

            </div>

            <div class="texto-inferior-pasos">
                <h2>A disfrutar de tu comida tradicional china</h2>
            </div>

        </div>

    </section>


<section class="container">

    <div class="row mb-4">
        <div class="col-12 text-center">
            <h2 class="titulo-seccion">Nuestros Platos</h2>
            <hr class="w-25 mx-auto">
        </div>
    </div>

    

    <!-- Grid de Productos -->
    <div class="row g-0">

        <?php if (!empty($listaproductos)): ?>

            <?php foreach ($listaproductos as $producto): ?>

                <div class="col-12 col-md-3 d-flex justify-content-center mb-4">

                    <div class="contenido-producto mb-5" style="width:24rem;">

                        <!-- Imagen del producto -->
                        <?php if (!empty($producto->getImagen())): ?>

                            <img
                                src="<?= htmlspecialchars(url . ltrim($producto->getImagen(), '/'), ENT_QUOTES, 'UTF-8') ?>"
                                class="card-img"
                                alt="<?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?>"
                                style="width: 100%; height: 220px; object-fit: cover;"
                            >

                        <?php else: ?>

                            <div class="text-center p-5">
                                Imagen no disponible
                            </div>

                        <?php endif; ?>

                        <div class="linea-amarilla"></div>

                        <!-- Información del producto -->
                        <div class="cuerpo-productos">

                            <h4 class="titulo-producto">
                                <?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?>
                            </h4>

                            <p class="descripcion-producto">
                                <?= htmlspecialchars($producto->getDescripcion() ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <p>
                                <strong>
                                    <?= number_format($producto->getPrecio(), 2, ',', '.') ?> €
                                </strong>
                            </p>

                            <!-- Botón para ir a la carta -->
                            <a
                                class="boton-agregar texto-boton"
                                href="<?= htmlspecialchars(url . '?controller=carta&action=index', ENT_QUOTES, 'UTF-8') ?>"
                            >
                                Ver en Carta
                            </a>

                        </div>

                        <div class="linea-amarilla"></div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="text-center">
                No hay productos disponibles por el momento.
            </p>

        <?php endif; ?>

    </div>

</section>
<!-- SECCIÓN INFORMACIÓN COMIDA CHINA -->
<section class="seccion-info-china">

    <div class="container-fluid">

        <div class="row seccion-info-contenido">

            <!-- COLUMNA 1 -->
            <div class="columna-info">
                <h4>Nuestra gastronomía</h4>
                <p>Descubre la auténtica comida china</p>
                <p>Tradición culinaria oriental</p>
                <p>Sabores únicos y especiales</p>
                <p>Recetas llenas de historia</p>
                <p>Ingredientes seleccionados</p>
                <p>Elaboraciones tradicionales</p>
                <p>Una experiencia para disfrutar</p>
            </div>

            <!-- COLUMNA 2 -->
            <div class="columna-info">
                <h4>Nuestra cocina</h4>
                <p>Platos preparados al momento</p>
                <p>Ingredientes frescos y naturales</p>
                <p>El equilibrio de los sabores</p>
                <p>La esencia de la cocina oriental</p>
                <p>Calidad en cada elaboración</p>
                <p>Pasión por nuestra gastronomía</p>
                <p>Tradición en cada receta</p>
            </div>

            <!-- COLUMNA 3 -->
            <div class="columna-info">
                <h4>Nuestras especialidades</h4>
                <p>Arroces tradicionales</p>
                <p>Tallarines orientales</p>
                <p>Carnes con sabores asiáticos</p>
                <p>Verduras frescas salteadas</p>
                <p>Entrantes para compartir</p>
                <p>Postres deliciosos</p>
                <p>Una carta para todos los gustos</p>
            </div>

            <!-- COLUMNA 4 -->
            <div class="columna-info">
                <h4>Haz tu pedido</h4>
                <p>Explora nuestra carta</p>
                <p>Selecciona tus platos favoritos</p>
                <p>Elige tu bebida preferida</p>
                <p>Añade un delicioso postre</p>
                <p>Confirma tu pedido fácilmente</p>
                <p>Preparamos tu comida con cariño</p>
                <p>¡Disfruta de nuestra cocina!</p>
            </div>

            <!-- COLUMNA 5 -->
            <div class="columna-info columna-redes">
                <h4>Síguenos</h4>

                <div class="iconos-redes">

                    <a href="#" target="_blank" aria-label="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>

                    <a href="#" target="_blank" aria-label="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>

                    <a href="#" target="_blank" aria-label="X">
                        <i class="bi bi-twitter-x"></i>
                    </a>

                </div>

                <p>Síguenos en nuestras redes sociales y descubre nuestras novedades.</p>
            </div>

        </div>

    </div>

</section>