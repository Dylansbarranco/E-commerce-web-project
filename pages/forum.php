<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foro - Celuflah</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            line-height: 1.6;
            color: #000000ff;
            background: #ffffff;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 3rem 1.5rem;
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 3rem;
            align-items: start;
        }

        .container > section {
            width: 100%;
        }

        h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #000;
            letter-spacing: -0.02em;
        }

        .container > section > p {
            font-size: 1.125rem;
            color: #666;
            margin-bottom: 2rem;
        }

        /* Mensajes de estado */
        .success, .error {
            padding: 1rem 1.25rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            font-weight: 500;
            border: 2px solid;
        }

        .success {
            background: #f0f0f0;
            border-color: #000;
            color: #000;
        }

        .error {
            background: #1a1a1a;
            border-color: #000;
            color: #fff;
        }

        /* Formulario */
        .forum-form {
            background: #fafafa;
            padding: 2.5rem;
            border-radius: 12px;
            border: 2px solid #000000ff;
            transition: border-color 0.3s ease;
        }

        .forum-form:hover {
            border-color: #000;
        }

        ._honey {
            position: absolute;
            left: -9999px;
            width: 1px;
            height: 1px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #000;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #d0d0d0;
            border-radius: 6px;
            font-size: 1rem;
            font-family: inherit;
            background: #fff;
            transition: all 0.2s ease;
            color: #1a1a1a;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        textarea:focus {
            outline: none;
            border-color: #000;
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.1);
        }

        textarea {
            resize: vertical;
            min-height: 150px;
            line-height: 1.5;
        }

        .forum-form > label {
            margin-top: 1.5rem;
        }

        .forum-form > input[type="text"],
        .forum-form > textarea {
            margin-bottom: 1.5rem;
        }

        .filter-btn,
        input[type="submit"] {
            background: #000;
            color: #fff;
            border: 2px solid #000;
            padding: 0.875rem 2rem;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .filter-btn:hover,
        input[type="submit"]:hover {
            background: #fff;
            color: #000;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .small-muted {
            color: #666;
            font-size: 0.9rem;
        }

        .small-muted strong {
            color: #000;
            font-weight: 600;
        }

        /* Aside */
        .forum-aside {
            position: sticky;
            top: 2rem;
        }

        .aside-card {
            background: #222; /* Cambiado de #000 a #222 para mejor contraste */
            color: #000;      /* Cambiado de #fff a #000 para letras negras */
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .aside-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            font-weight: 700;
            color: #000; /* Letras negras */
        }

        .aside-card h4 {
            font-size: 1.125rem;
            margin-bottom: 0.75rem;
            font-weight: 600;
            margin-top: 0.5rem;
            color: #000; /* Letras negras */
        }

        .aside-card p {
            margin-bottom: 0.75rem;
            color: #222; /* Letras oscuras */
            line-height: 1.6;
        }

        .aside-card strong {
            color: #000;
            font-weight: 600;
        }

        .aside-card hr {
            border: none;
            border-top: 1px solid #444;
            margin: 1.5rem 0;
        }

        .aside-card ul {
            list-style: none;
            padding-left: 0;
        }

        .aside-card ul li {
            padding-left: 1.5rem;
            margin-bottom: 0.5rem;
            position: relative;
            color: #222; /* Letras oscuras */
        }

        .aside-card ul li::before {
            content: "→";
            position: absolute;
            left: 0;
            font-weight: bold;
            color: #000; /* Flecha negra */
        }

        /* Responsive */
        @media (max-width: 968px) {
            .container {
                grid-template-columns: 1fr;
                gap: 2rem;
                padding: 2rem 1rem;
            }

            .forum-aside {
                position: static;
            }

            h1 {
                font-size: 2rem;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .forum-form {
                padding: 1.5rem;
            }
        }

        @media (max-width: 640px) {
            h1 {
                font-size: 1.75rem;
            }

            .container > section > p {
                font-size: 1rem;
            }

            .forum-form {
                padding: 1.25rem;
            }

            .aside-card {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <?php include "../includes/header.php"; ?>

    <section class="container">
        <section>
            <h1>Foro / Contacto</h1>
            <p>Haz una pregunta o reporta un problema y nos llegará por email.</p>

            <?php if(isset($_GET['status']) && $_GET['status']=="ok"){ ?>
                <div class="success">✓ Tu mensaje se ha enviado correctamente. Gracias.</div>
            <?php } elseif(isset($_GET['status']) && $_GET['status']=="err"){ ?>
                <div class="error">✕ Hubo un error al enviar el mensaje. Inténtalo de nuevo.</div>
            <?php } ?>

            <form method="post" action="https://formsubmit.co/zorrostop@gmail.com" class="forum-form">
                <input type="text" name="_honey" class="_honey">
                <input type="hidden" name="_subject" value="[Foro Celuflah] Nuevo mensaje">
                <input type="hidden" name="_next" value="http://localhost/E-commerce-web-project/pages/forum.php?status=ok">
                <input type="hidden" name="_captcha" value="true">

                <div class="form-row">
                    <div>
                        <label>Nombre</label>
                        <input type="text" name="name" required>
                    </div>
                    <div>
                        <label>Correo electrónico</label>
                        <input type="email" name="email" required>
                    </div>
                </div>

                <label>Asunto</label>
                <input type="text" name="subject" required>

                <label>Mensaje</label>
                <textarea name="message" rows="6" required></textarea>

                <div style="display:flex;gap:1rem;align-items:center;margin-top:1rem;flex-wrap:wrap;">
                    <input type="submit" value="Enviar mensaje" class="filter-btn">
                    <div class="small-muted">O escríbenos por <strong>zorrostop@gmail.com</strong></div>
                </div>
            </form>
        </section>

        <aside class="forum-aside">
            <div class="aside-card">
                <h3>Contacto rápido</h3>
                <p>Teléfono: <strong>+57 315 7978052</strong></p>
                <p>Email: <strong>zorrostop@gmail.com</strong></p>
                <hr>
                <h4>Horario</h4>
                <p>Lun - Vie: 09:00 - 18:00</p>
                <p>Sáb: 10:00 - 14:00</p>
                <hr>
                <h4>Consejos para preguntas</h4>
                <ul>
                    <li>Describe el modelo y versión de Android.</li>
                    <li>Incluye capturas si es posible.</li>
                    <li>Prioriza el problema principal.</li>
                </ul>
            </div>
        </aside>
    </section>

    <?php include "../includes/footer.php"; ?>
</body>
</html>