<?php
// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "dulcecapricho");

// Verificar conexión
if ($conexion->connect_error) {
    die("❌ Error de conexión: " . $conexion->connect_error);
}

$productos = [
    // 🧁 CATALOGO PRINCIPAL
    ["nombre" => "Muffins de Chocolate", "categoria" => "Tortas y Dulces", "descripcion" => "Esponjosos y llenos de cacao, perfectos para un momento dulce.", "precio" => 12000, "stock" => 20, "imagen" => "assets/muffins.jpg"],
    ["nombre" => "Cookies con Chispitas", "categoria" => "Galletas", "descripcion" => "Crujientes por fuera, suaves por dentro. El clásico favorito.", "precio" => 10000, "stock" => 30, "imagen" => "assets/cookies.jpg"],
    ["nombre" => "Red Velvet", "categoria" => "Tortas", "descripcion" => "Bizcochuelo rojo aterciopelado con crema de queso. Elegancia en cada bocado.", "precio" => 35000, "stock" => 8, "imagen" => "assets/redvelvet.jpg"],
    ["nombre" => "Cheesecake de Frutilla", "categoria" => "Postres", "descripcion" => "Base crocante y cubierta de frutillas frescas. Refrescante y delicioso.", "precio" => 28000, "stock" => 10, "imagen" => "assets/chesee.jpg"],
    ["nombre" => "Brownies Tentación", "categoria" => "Brownies", "descripcion" => "Intensos en chocolate con nueces tostadas. Un vicio irresistible.", "precio" => 15000, "stock" => 15, "imagen" => "assets/brownies.jpg"],

    // 🎂 COMBOS
    ["nombre" => "Combo Dulce Capricho", "categoria" => "Combos", "descripcion" => "6 Muffins + 6 Cookies + 4 Brownies", "precio" => 30000, "stock" => 10, "imagen" => "assets/combo1.jpg"],
    ["nombre" => "Combo Cumpleaños Feliz", "categoria" => "Combos", "descripcion" => "1 Red Velvet + 12 Muffins + 12 Cookies", "precio" => 60000, "stock" => 5, "imagen" => "assets/combo2.jpg"],
    ["nombre" => "Combo Amor y Dulzura", "categoria" => "Combos", "descripcion" => "1 Cheesecake + 6 Brownies + 6 Muffins", "precio" => 45000, "stock" => 8, "imagen" => "assets/combo3.jpg"],

    // 🌾 ESPECIALES SIN TACC / DIABÉTICOS
    ["nombre" => "Budín de Almendras Sin T.A.C.C", "categoria" => "Especiales", "descripcion" => "Suave y húmedo, elaborado con harina de almendras y endulzado naturalmente.", "precio" => 18000, "stock" => 12, "imagen" => "assets/budin-almendra.jpg"],
    ["nombre" => "Tarta de Manzana Light", "categoria" => "Especiales", "descripcion" => "Base integral sin gluten con manzanas frescas y endulcorante apto para diabéticos.", "precio" => 20000, "stock" => 10, "imagen" => "assets/tarta-manzana.jpg"],
    ["nombre" => "Cheesecake Light", "categoria" => "Especiales", "descripcion" => "Versión sin azúcar y sin gluten, con queso descremado y frutillas frescas.", "precio" => 25000, "stock" => 8, "imagen" => "assets/cheesecake-light.jpg"],
    ["nombre" => "Brownies Saludables", "categoria" => "Especiales", "descripcion" => "Hechos con cacao amargo, sin harina de trigo y sin azúcar añadida.", "precio" => 16000, "stock" => 10, "imagen" => "assets/brownies-saludables.jpg"],

    // 🍰 COMBOS ESPECIALES
    ["nombre" => "Combo Saludable Delicia", "categoria" => "Combos Especiales", "descripcion" => "1 Budín de Almendras + 6 Brownies Saludables", "precio" => 32000, "stock" => 6, "imagen" => "assets/combo-salud1.jpg"],
    ["nombre" => "Combo Sin Culpa", "categoria" => "Combos Especiales", "descripcion" => "1 Cheesecake Light + 1 Tarta de Manzana Light", "precio" => 40000, "stock" => 6, "imagen" => "assets/combo-salud2.jpg"]
];

// Insertar cada producto
foreach ($productos as $p) {
    $sql = "INSERT INTO productos (nombre, categoria, descripcion, precio, stock, imagen)
            VALUES ('{$p['nombre']}', '{$p['categoria']}', '{$p['descripcion']}', '{$p['precio']}', '{$p['stock']}', '{$p['imagen']}')";
    
    if ($conexion->query($sql) === TRUE) {
        echo "✅ Producto agregado: {$p['nombre']}<br>";
    } else {
        echo "❌ Error con {$p['nombre']}: " . $conexion->error . "<br>";
    }
}

$conexion->close();
echo "<br><strong>🎉 Todos los productos fueron cargados correctamente.</strong>";
?>
