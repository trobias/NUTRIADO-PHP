<?php
require 'db.php';

// Obtener productos de la base
$productos = [];
$sql = "SELECT id, nombre, categoria, precio, imagen FROM productos ORDER BY id ASC";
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
    <title>Comprar | Nutriado</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<header class="header">
    <nav class="nav">
        <div class="nav-container">
            <div class="nav-logo">Nutr<span class="ia-highlight">ia</span>do</div>
            <ul class="nav-menu">
                <li><a href="index.html" class="nav-link">Inicio</a></li>
                <li><a href="productos.php" class="nav-link">Productos</a></li>
                <li><a href="comprar.php" class="nav-link active">Comprar</a></li>
                <li><a href="index.html#contacto" class="nav-link">Contacto</a></li>
            </ul>
        </div>
    </nav>
</header>

<main class="main">
<section class="purchase-section">
<div class="container">
    <h1>Finalizar Compra</h1>
    <p class="section-subtitle">Seleccioná tus productos y completá tus datos</p>

    <form class="purchase-form" id="purchase-form">

        <div class="form-section">
            <h2>Información Personal</h2>

            <div class="form-group">
                <label for="nombre">Nombre Completo *</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>

            <div class="form-group">
                <label for="email">Correo Electrónico *</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="telefono">Teléfono *</label>
                <input type="tel" id="telefono" name="telefono" required>
            </div>
        </div>

        <div class="form-section">
            <h2>Productos Disponibles</h2>

            <div class="product-selection">
                <?php foreach ($productos as $p): ?>
                    <label class="product-checkbox-item">
                        <input
                            type="checkbox"
                            name="productos[]"
                            value="<?= htmlspecialchars($p['nombre']) ?>"
                            data-price="<?= $p['precio'] ?>"
                        >

                        <span class="product-checkbox-label">
                            <span class="product-name"><?= htmlspecialchars($p['nombre']) ?></span>
                            <span class="product-price-small">$<?= $p['precio'] ?></span>
                        </span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="form-section">
            <h2>Método de Pago</h2>
            <div class="form-group">
                <select id="pago" name="pago" required>
                    <option value="">Seleccionar método</option>
                    <option value="tarjeta">Tarjeta de Crédito/Débito</option>
                    <option value="transferencia">Transferencia Bancaria</option>
                    <option value="efectivo">Contraentrega</option>
                </select>
            </div>
        </div>

        <div class="form-section">
            <div class="order-summary">
                <h3>Resumen</h3>

                <div class="summary-line">
                    <span>Subtotal:</span>
                    <span id="subtotal">$0.00</span>
                </div>

                <div class="summary-line">
                    <span>Envío:</span>
                    <span id="shipping">$5.99</span>
                </div>

                <div class="summary-line total">
                    <span>Total:</span>
                    <span id="total">$5.99</span>
                </div>
            </div>
        </div>

        <button class="cta-button" type="submit">Confirmar Compra</button>

    </form>
</div>
</section>
</main>

<footer class="footer">
    <div class="footer-content">
        <div class="footer-links">
            <a href="index.html">Inicio</a>
            <a href="productos.php">Productos</a>
            <a href="comprar.php">Comprar</a>
        </div>
        <div class="footer-info">
            <p>&copy; 2025 Nutriado. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>

<!-- jQuery + Validation -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/jquery.validation/1.19.5/jquery.validate.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const checkboxes = document.querySelectorAll("input[name='productos[]']");
    const subtotalEl = document.getElementById("subtotal");
    const shippingEl = document.getElementById("shipping");
    const totalEl = document.getElementById("total");
    const SHIPPING_COST = 5.99;

    function updateTotal() {
        let subtotal = 0;

        checkboxes.forEach(cb => {
            const parent = cb.closest(".product-checkbox-item");
            if (cb.checked) {
                subtotal += parseFloat(cb.dataset.price);
                parent.classList.add("selected");
            } else {
                parent.classList.remove("selected");
            }
        });

        const shipping = subtotal > 0 ? SHIPPING_COST : 0;
        const total = subtotal + shipping;

        subtotalEl.textContent = "$" + subtotal.toFixed(2);
        shippingEl.textContent = "$" + shipping.toFixed(2);
        totalEl.textContent = "$" + total.toFixed(2);
    }

    checkboxes.forEach(cb => cb.addEventListener("change", updateTotal));

    // ======================================
    //   VALIDACIÓN JQUERY - INTEGRACIÓN TP
    // ======================================
    $("#purchase-form").validate({
        rules: {
            nombre: { required: true, minlength: 3 },
            email: { required: true, email: true },
            telefono: { required: true, minlength: 6 },
            pago: { required: true }
        },
        messages: {
            nombre: {
                required: "Ingresá tu nombre.",
                minlength: "Al menos 3 caracteres."
            },
            email: {
                required: "Ingresá tu email.",
                email: "Formato inválido."
            },
            telefono: {
                required: "Ingresá un teléfono.",
                minlength: "Muy corto."
            },
            pago: {
                required: "Elegí un método de pago."
            }
        },
        errorPlacement: function(error, element) {
            error.insertAfter(element);
            error.css({
                color: "#d9534f",
                fontWeight: "bold",
                marginTop: "5px"
            });
        },
        highlight: function(element) {
            $(element).css({
                borderColor: "#d9534f",
                background: "#fdecea"
            }).fadeOut(100).fadeIn(100);
        },
        unhighlight: function(element) {
            $(element).css({
                borderColor: "#28a745",
                background: "#e9fbe7"
            });
        },
        submitHandler: function(form) {
            alert("✔ Compra confirmada. ¡Gracias por elegir Nutriado!");
            form.submit();
        }
    });
});
</script>

</body>
</html>
