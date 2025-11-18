<?php
// productos.php
require 'db.php';

// Traer todos los productos de la base
$productos = [];
$sql = "SELECT id, nombre, categoria, precio, descripcion, imagen, stock, nutrientes FROM productos ORDER BY id ASC";
$res = $conn->query($sql);

if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $productos[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos | Nutriado</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="header">
        <nav class="nav">
            <div class="nav-container">
                <div class="nav-logo">Nutr<span class="ia-highlight">ia</span>do</div>
                <ul class="nav-menu">
                    <li><a href="index.html" class="nav-link">Inicio</a></li>
                    <li><a href="productos.php" class="nav-link active">Productos</a></li>
                    <li><a href="comprar.php" class="nav-link">Comprar</a></li>
                    <li><a href="index.html#contacto" class="nav-link">Contacto</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="main">
        <section class="products-section">
            <div class="container">
                <h1>Catálogo de Productos</h1>
                <p class="section-subtitle">Descubre nuestra selección de productos nutricionales</p>

                <!-- Botones vista tarjetas / tabla -->
                <div class="view-toggle">
                    <button id="btn-cards" class="toggle-btn active" aria-label="Vista de tarjetas">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                            <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                            <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                            <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                        </svg>
                        Tarjetas
                    </button>
                    <button id="btn-table" class="toggle-btn" aria-label="Vista de tabla">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="8" y1="6" x2="21" y2="6"></line>
                            <line x1="8" y1="12" x2="21" y2="12"></line>
                            <line x1="8" y1="18" x2="21" y2="18"></line>
                            <line x1="3" y1="6" x2="3.01" y2="6"></line>
                            <line x1="3" y1="12" x2="3.01" y2="12"></line>
                            <line x1="3" y1="18" x2="3.01" y2="18"></line>
                        </svg>
                        Tabla
                    </button>
                </div>

                <!-- Vista TARJETAS -->
                <div id="cards-view" class="products-grid">
                    <?php if (count($productos) > 0): ?>
                        <?php foreach ($productos as $p): ?>
                            <div class="product-card">
                                <div class="product-image">
                                    <img src="images/<?= htmlspecialchars($p['imagen']) ?>"
                                         alt="<?= htmlspecialchars($p['nombre']) ?>">
                                </div>
                                <div class="product-info">
                                    <h3><?= htmlspecialchars($p['nombre']) ?></h3>
                                    <p class="product-category">
                                        <?= htmlspecialchars($p['categoria']) ?>
                                    </p>
                                    <p class="product-price">$<?= number_format($p['precio'], 2) ?></p>
                                    <a href="producto.php?id=<?= $p['id'] ?>" class="btn-small">Ver más</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No hay productos cargados todavía.</p>
                    <?php endif; ?>
                </div>

                <!-- Vista TABLA -->
                <div id="table-view" class="table-container" style="display: none;">
                    <table class="products-table">
                        <thead>
                            <tr>
                                <th>Nombre del Producto</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Disponibilidad</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (count($productos) > 0): ?>
                            <?php foreach ($productos as $p): ?>
                                <tr>
                                    <td><?= htmlspecialchars($p['nombre']) ?></td>
                                    <td><?= htmlspecialchars($p['categoria']) ?></td>
                                    <td>$<?= number_format($p['precio'], 2) ?></td>
                                    <td>
                                        <?php if ($p['stock'] > 10): ?>
                                            <span class="status available">Disponible</span>
                                        <?php elseif ($p['stock'] > 0): ?>
                                            <span class="status limited">Stock limitado</span>
                                        <?php else: ?>
                                            <span class="status unavailable">Agotado</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><a href="producto.php?id=<?= $p['id'] ?>" class="btn-small">Ver Más</a></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5">No hay productos cargados todavía.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-links">
                <a href="index.html">Inicio</a>
                <a href="productos.php">Productos</a>
                <a href="comprar.php">Comprar</a>
                <a href="index.html#contacto">Contacto</a>
            </div>
            <div class="footer-info">
                <p>&copy; 2025 Nutriado. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Script para alternar entre vistas -->
    <script>
        const btnCards = document.getElementById('btn-cards');
        const btnTable = document.getElementById('btn-table');
        const cardsView = document.getElementById('cards-view');
        const tableView = document.getElementById('table-view');

        btnCards.addEventListener('click', () => {
            cardsView.style.display = 'grid';
            tableView.style.display = 'none';
            btnCards.classList.add('active');
            btnTable.classList.remove('active');
        });

        btnTable.addEventListener('click', () => {
            cardsView.style.display = 'none';
            tableView.style.display = 'block';
            btnTable.classList.add('active');
            btnCards.classList.remove('active');
        });
    </script>
</body>
</html>
