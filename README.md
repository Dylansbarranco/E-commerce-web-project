# Sitio Web de E-commerce: Celuflah 🚀

Este proyecto es una tienda en línea desarrollada con **HTML, CSS, JavaScript, PHP y MySQL**. Es una plataforma pensada para usuarios interesados en armar su propio PC, ofreciendo una gran variedad de componentes para la venta. Aquí encontrarás procesadores, tarjetas gráficas, placas madre, RAM, dispositivos de almacenamiento, fuentes de poder y periféricos.

## Características principales 🛒

- **Autenticación de usuarios:** Regístrate, inicia sesión y cierra sesión de forma segura para acceder a todas las funciones y realizar compras.
- **Listado de productos:** Explora una amplia gama de componentes de PC, organizados por tipo y marca. ¡Busca y encuentra fácilmente lo que necesitas!
- **Carrito de compras:** Añade productos al carrito, revisa tus artículos y finaliza tu compra cuando estés listo.
- **Proceso de pago seguro:** Revisa tu pedido, ingresa datos de envío y pago, y realiza tu compra de manera protegida.
- **Perfil de usuario:** Accede a tu historial de pedidos, actualiza tu información y gestiona tus preferencias desde tu perfil.

En resumen, esta tienda online te ofrece una experiencia cómoda y amigable para comprar accesorios y componentes de teléfonos celulares, navegar, elegir y adquirir productos de manera eficiente.


## Estructura del Proyecto 📁

```
project/
│   homePage.php
│   README.md
|   requirements.txt  
│
├───admin
│       admin.css
│       adminDashboard.php
│       adminOrders.php
│
├───assets
│   ├───css
│   │       style.css
│   │       style1.css
|   |
│   │
│   └───js
|───images/
|
├───config
│       cartManagement.php
|       deleteCartlem.php
|       forumSubmit.php
│       login.php
│       logout.php
│       orderManagement.php
│       signup.php
│
├───DB-setup
│       scraping_products_data.py
│       setupsprint_ecommerce_website.sql
│
├───includes
│       database.php
│       footer.php
│       header.php
│
├───loaders
│       cartItemsLoader.php
│       profilePastOrdersLoader.php
│       shopProductLoader.php
│
└───pages
        brandsPage.php
        cartPage.php
        checkoutPage.php
        forum.php
        orderConfirmedPage.php
        productDetailPage.php
        profilePage.php
        shopPage.php
        signinPage.php
        SignUpPage.php
```

## Instalación del Proyecto ⚙️

1. Si tienes **XAMPP** instalado, clona este repositorio en la carpeta “htdocs” de tu instalación (por ejemplo, `C:\xampp\htdocs` en Windows). Si no lo tienes, descárgalo [aquí](https://www.apachefriends.org/download.html).
   ```
   ```
2. Inicia **Apache** y **MySQL** desde el panel de XAMPP:

   - Si MySQL corre en otro puerto, cambia el número de puerto en `includes/database.php` y `DB-setup/scraping_products_data.py`.

3. Configura la base de datos:
   - Abre ["http://localhost/phpmyadmin"](http://localhost/phpmyadmin/) y crea una base de datos llamada **setupsprint_ecommerce_website**.
      - Ejecuta las consultas SQL que están en la carpeta **DB-setup** para crear las tablas necesarias.
      - Para cargar los datos de productos, asegúrate de tener el archivo **catalogo.csv** en la ruta `c/ecomerce_documentos/catalogo.csv`. 
      - Ejecuta el script Python (**scraping_products_data.py**) que extrae los datos desde ese archivo CSV y los inserta en la base de datos.

4. Abre el proyecto en tu navegador: ["http://localhost/homePage.php"](http://localhost/E-commerce-web-project/homePage.php)

***