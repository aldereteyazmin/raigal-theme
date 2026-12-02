# RAIGAL — tema de WordPress

Tema a medida para la tienda RAIGAL (yerba, mates y accesorios). Autora: Yazmin Alderete.

## Requisitos
- WordPress 6.5 o superior (probado en 7.1)
- PHP 7.4 o superior
- WooCommerce activo

## Páginas
| Página | Plantilla | Tipo |
| --- | --- | --- |
| Inicio (tienda) | `front-page.php` | Dinámica: productos de WooCommerce con filtro por AJAX y combos |
| El mate | `page-el-mate.php` | Estática |
| Nuestra historia | `page-nuestra-historia.php` | Estática |
| Contacto | `page-contacto.php` | Formulario, datos y mapa |

El header (`header.php`) y el footer (`footer.php`) son los mismos en todo el sitio.

## Estructura
```
assets/css/main.css     Estilos (escritorio, tablet y celular)
assets/js/main.js       Menú, filtro AJAX y carrito sin recargar
assets/img, icons, fonts
inc/ajax-productos.php  Filtro de productos por AJAX (admin-ajax.php)
inc/combos.php          Combos: productos incluidos y ahorro
inc/woocommerce.php     Cards de producto y ajustes de WooCommerce
inc/formularios.php     Contacto y newsletter (se guardan en el panel)
inc/customizer.php      Datos de contacto editables
inc/template-tags.php   Funciones de ayuda
```

## Desde el panel
- **Menús:** Apariencia → Menús (principal, footer Tienda y footer Nosotros).
- **Datos de contacto, mapa y redes:** Apariencia → Personalizar → Datos de RAIGAL.
- **Detalle debajo del nombre** ("1 kg", "Virola de alpaca"): descripción corta del producto.
- **Combos:** productos de la categoría *Combos*. Precio normal = suma de los productos, precio rebajado = precio del combo. En *Productos vinculados → Productos incluidos en el combo* se eligen los productos que trae.
- **Mensajes y suscriptores:** menús *Mensajes* y *Suscriptores*.
