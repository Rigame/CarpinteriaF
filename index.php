<!DOCTYPE html>
<html lang="es">
<?php
// CONEXIÓN A BASE DE DATOS REAL
include("config/database.php");

// Obtener muebles de la base de datos
$resultado_muebles = $conexion->query("SELECT * FROM muebles ORDER BY id DESC");

// Verificar si hay resultados
$hay_muebles = $resultado_muebles->num_rows > 0;

// Si no hay muebles, usar array vacío para el JavaScript
$muebles_array = array();
if($hay_muebles) {
    while($row = $resultado_muebles->fetch_assoc()) {
        $muebles_array[] = $row;
    }
}
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fernando Carpintería - Muebles de Calidad Hechos a Medida en Misiones</title>
    <meta name="description" content="Fernando Carpintería - Muebles de calidad hechos a medida en Misiones, Argentina. Diseño personalizado y materiales premium. 15+ años de experiencia.">
    <meta name="keywords" content="carpintería, muebles, madera, misiones, argentina, muebles a medida, algarrobo, pino, roble">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <style>
        /* Variables CSS Mejoradas */
        :root {
            --primary-color: #8B4513;
            --secondary-color: #D2691E;
            --accent-color: #F4A460;
            --light-color: #F5F5DC;
            --dark-color: #3E2723;
            --nav-color: #5D4037;
            --text-color: #2D2D2D;
            --white: #FFFFFF;
            --background-color: #F8F4E9;
            --card-color: #FFFFFF;
            --success-color: #28a745;
            --error-color: #dc3545;
            --warning-color: #ffc107;
            
            /* Nuevas variables para mejorar la escalabilidad */
            --font-size-base: 1rem;
            --font-size-lg: 1.25rem;
            --font-size-xl: 1.5rem;
            --font-size-xxl: 2rem;
            --spacing-xs: 0.5rem;
            --spacing-sm: 1rem;
            --spacing-md: 1.5rem;
            --spacing-lg: 2rem;
            --spacing-xl: 3rem;
            --border-radius: 8px;
            --transition: all 0.3s ease;
        }
        
        /* Reset y estilos base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--background-color);
            color: var(--text-color);
            line-height: 1.6;
            font-size: var(--font-size-base);
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        /* Header */
        header {
            background-color: var(--nav-color);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }
        
        .logo {
            display: flex;
            align-items: center;
        }
        
        .logo-img {
            width: 60px;
            height: auto;
            margin-right: 15px;
        }
        
        .logo-text {
            font-size: 24px;
            font-weight: bold;
            color: var(--white);
        }
        
        .logo-text span {
            display: block;
            font-size: 16px;
            color: var(--accent-color);
        }
        
        /* Navegación */
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 25px;
        }
        
        nav ul li a {
            text-decoration: none;
            color: var(--white);
            font-weight: 500;
            transition: color 0.3s;
            position: relative;
        }
        
        nav ul li a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: var(--accent-color);
            left: 0;
            bottom: -5px;
            transition: width 0.3s;
        }
        
        nav ul li a:hover,
        nav ul li a.active {
            color: var(--accent-color);
        }
        
        nav ul li a:hover:after,
        nav ul li a.active:after {
            width: 100%;
        }
        
        /* Mejorar accesibilidad - focus visible */
        a:focus, button:focus {
            outline: 2px solid var(--accent-color);
            outline-offset: 2px;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: var(--white);
            padding: 120px 0;
            text-align: center;
        }
        
        .hero h1 {
            font-size: calc(var(--font-size-xxl) * 1.5);
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        
        .hero p {
            font-size: var(--font-size-lg);
            max-width: 800px;
            margin: 0 auto 40px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }
        
        .contact-info {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 40px;
            flex-wrap: wrap;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            background-color: rgba(255,255,255,0.2);
            padding: 12px 25px;
            border-radius: 30px;
            transition: all 0.3s;
            backdrop-filter: blur(5px);
        }
        
        .contact-item:hover {
            transform: translateY(-5px);
            background-color: rgba(255,255,255,0.3);
        }
        
        .contact-item i {
            margin-right: 10px;
            font-size: 1.3rem;
        }
        
        .contact-item a {
            color: white;
            text-decoration: none;
        }
        
        /* Secciones */
        .section-title {
            text-align: center;
            margin: 80px 0 50px;
            position: relative;
        }
        
        .section-title h2 {
            font-size: var(--font-size-xxl);
            color: var(--primary-color);
            display: inline-block;
            padding-bottom: 15px;
        }
        
        .section-title h2:after {
            content: '';
            position: absolute;
            width: 100px;
            height: 4px;
            background-color: var(--secondary-color);
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
        }
        
        /* Sobre Nosotros */
        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-bottom: 80px;
            align-items: center;
        }
        
        .about-text h3 {
            font-size: var(--font-size-xl);
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        
        .about-text p {
            margin-bottom: 20px;
            line-height: 1.8;
        }
        
        .about-image {
            height: 400px;
            background-image: url('https://images.unsplash.com/photo-1601760561441-16420502c7e0?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        /* Categorías de muebles */
        .furniture-categories {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 80px;
        }

        .furniture-categories.compact {
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 15px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .furniture-categories.single-row {
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            justify-content: center;
            max-width: 500px;
        }

        .furniture-categories.single-product {
            grid-template-columns: 1fr;
            max-width: 300px;
            gap: 0;
        }
        
        .category-card {
            background-color: var(--card-color);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
            border: 1px solid #eee;
        }
        
        .category-card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--primary-color);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s;
        }
        
        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }
        
        .category-card:hover:before {
            transform: scaleX(1);
        }
        
        .category-img {
            height: 160px;
            width: 100%;
            object-fit: cover;
            transition: transform 0.4s;
            flex-shrink: 0;
            aspect-ratio: 16/9;
            loading: lazy;
        }
        
        .category-card:hover .category-img {
            transform: scale(1.03);
        }
        
        .category-content {
            padding: 15px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .category-content h3 {
            font-size: 1.2rem;
            margin-bottom: 8px;
            color: var(--primary-color);
            line-height: 1.3;
            font-weight: 600;
        }
        
        .category-content p {
            margin-bottom: 12px;
            color: #666;
            line-height: 1.5;
            font-size: 0.85rem;
            flex-grow: 1;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .category-price {
            font-size: 1rem;
            font-weight: bold;
            color: var(--secondary-color);
            margin-bottom: 12px;
        }
        
        .furniture-categories.compact .category-card {
            max-height: 280px;
        }

        .furniture-categories.compact .category-img {
            height: 130px;
        }

        .furniture-categories.compact .category-content {
            padding: 12px;
        }

        .furniture-categories.compact .category-content h3 {
            font-size: 1.1rem;
            margin-bottom: 6px;
        }

        .furniture-categories.compact .category-content p {
            font-size: 0.8rem;
            margin-bottom: 8px;
            -webkit-line-clamp: 2;
        }

        .furniture-categories.compact .category-price {
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .furniture-categories.single-product .category-card {
            max-height: 250px;
        }

        .furniture-categories.single-product .category-img {
            height: 120px;
        }

        .furniture-categories.single-product .category-content {
            padding: 10px;
        }

        .furniture-categories.single-product .category-content h3 {
            font-size: 1rem;
        }

        .furniture-categories.single-product .category-content p {
            font-size: 0.75rem;
            margin-bottom: 6px;
            -webkit-line-clamp: 2;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            color: var(--white);
            padding: 8px 16px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(139, 69, 19, 0.2);
            font-size: 0.85rem;
            margin-top: auto;
            min-height: 44px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(139, 69, 19, 0.3);
        }
        
        .btn-danger {
            background: linear-gradient(to right, var(--error-color), #c82333);
        }

        /* Estilos para subida de archivos */
        .file-upload-container {
            margin-bottom: 15px;
        }
        
        .file-upload-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .file-upload-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }
        
        .file-upload-input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 1rem;
            transition: border 0.3s;
            background-color: var(--white);
        }
        
        .file-upload-button {
            position: absolute;
            right: 5px;
            top: 5px;
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 7px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
            min-height: 44px;
        }
        
        .image-preview {
            margin-top: 10px;
            text-align: center;
        }
        
        .image-preview img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        /* Mejoras para la accesibilidad visual */
        .error-message {
            color: var(--error-color);
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        .form-group input.error,
        .form-group textarea.error {
            border-color: var(--error-color);
        }
        
        /* Galería */
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 80px;
        }
        
        .gallery-item {
            height: 220px;
            width: 100%;
            object-fit: cover;
            border-radius: 8px;
            transition: all 0.4s;
            cursor: pointer;
            loading: lazy;
        }
        
        .gallery-item:hover {
            transform: scale(1.05);
        }
        
        /* Modal para galería */
        .gallery-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.9);
            z-index: 1100;
            align-items: center;
            justify-content: center;
        }
        
        .gallery-modal-content {
            position: relative;
            max-width: 90%;
            max-height: 90%;
        }
        
        .gallery-modal-img {
            max-width: 100%;
            max-height: 90vh;
            border-radius: 8px;
        }
        
        .close-gallery {
            position: absolute;
            top: -40px;
            right: 0;
            color: white;
            font-size: 2rem;
            cursor: pointer;
        }
        
        .gallery-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            font-size: 2rem;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .gallery-nav.prev {
            left: 20px;
        }
        
        .gallery-nav.next {
            right: 20px;
        }
        
        /* Formulario de presupuesto */
        .budget-section {
            background-color: var(--card-color);
            padding: 60px 0;
            margin-bottom: 80px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .budget-form {
            max-width: 800px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group.full-width {
            grid-column: 1 / -1;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
            font-size: 1rem;
            transition: border 0.3s;
            background-color: var(--white);
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: var(--primary-color);
            outline: none;
        }
        
        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }
        
        .btn-submit {
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 5px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
            position: relative;
            min-height: 60px;
        }
        
        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(139, 69, 19, 0.4);
        }
        
        .btn-text {
            display: inline;
        }
        
        .btn-loading {
            display: none;
        }
        
        .btn-submit:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }
        
        /* Footer */
        footer {
            background-color: var(--dark-color);
            color: var(--white);
            padding: 70px 0 30px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer-section h3 {
            font-size: 1.5rem;
            margin-bottom: 25px;
            color: var(--accent-color);
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer-section h3:after {
            content: '';
            position: absolute;
            width: 50px;
            height: 3px;
            background: var(--accent-color);
            bottom: 0;
            left: 0;
        }
        
        .footer-section p {
            color: #ccc;
            margin-bottom: 15px;
            line-height: 1.7;
        }
        
        .footer-section a {
            color: #ccc;
            text-decoration: none;
            display: block;
            margin-bottom: 12px;
            transition: color 0.3s;
        }
        
        .footer-section a:hover {
            color: var(--accent-color);
            padding-left: 5px;
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            background-color: rgba(255,255,255,0.1);
            border-radius: 50%;
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            background-color: var(--accent-color);
            transform: translateY(-3px);
        }
        
        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.1);
            font-size: 0.9rem;
            color: #999;
        }
        
        /* Botón flotante de WhatsApp */
        .whatsapp-float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 25px;
            right: 25px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }
        
        .whatsapp-float:hover {
            background-color: #128C7E;
            transform: scale(1.1);
        }
        
        /* Modal para productos */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.8);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background-color: var(--card-color);
            padding: 30px;
            border-radius: 10px;
            max-width: 800px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
        }
        
        .close-modal {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--dark-color);
        }
        
        .product-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 20px;
        }
        
        .product-image {
            height: 300px;
            width: 100%;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .product-info h3 {
            font-size: 1.8rem;
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        
        .product-price {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--secondary-color);
            margin-bottom: 15px;
        }
        
        /* Login */
        .login-section {
            background-color: var(--card-color);
            padding: 60px 0;
            margin-bottom: 80px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .login-form {
            max-width: 400px;
            margin: 0 auto;
        }
        
        /* Estilos para el campo de contraseña con toggle */
        .password-container {
            position: relative;
            width: 100%;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            padding: 5px;
            font-size: 1rem;
        }

        .password-toggle:hover {
            color: var(--primary-color);
        }

        .password-input {
            padding-right: 45px !important;
        }
        
        /* Admin Panel */
        .admin-panel {
            background-color: var(--card-color);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 40px;
        }
        
        .admin-actions {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .admin-section {
            margin-bottom: 40px;
            padding: 20px;
            border: 1px solid #eee;
            border-radius: 8px;
            background-color: var(--white);
        }
        
        .admin-section h3 {
            margin-bottom: 20px;
            color: var(--primary-color);
            border-bottom: 2px solid var(--accent-color);
            padding-bottom: 10px;
        }
        
        .product-form, .gallery-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .product-list, .gallery-list {
            margin-top: 20px;
        }
        
        .product-item, .gallery-item-admin {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border: 1px solid #eee;
            border-radius: 5px;
            margin-bottom: 10px;
            background-color: var(--white);
        }
        
        .product-item img, .gallery-item-admin img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
        }
        
        .product-info-admin, .gallery-info-admin {
            flex-grow: 1;
            margin-left: 15px;
        }
        
        .product-actions, .gallery-actions {
            display: flex;
            gap: 10px;
        }
        
        /* Indicador de cantidad de productos */
        .products-count {
            text-align: center;
            color: #888;
            margin-bottom: 20px;
            font-style: italic;
            font-size: 0.9rem;
        }

        /* Filtros de productos */
        .filters {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .filter-btn {
            background-color: var(--card-color);
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            padding: 8px 20px;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            min-height: 44px;
        }

        .filter-btn.active, .filter-btn:hover {
            background-color: var(--primary-color);
            color: var(--white);
        }

        /* Testimonios - Mejor semántica */
        .testimonials {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 80px;
        }

        .testimonial-card {
            background-color: var(--card-color);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            position: relative;
        }

        .testimonial-card:before {
            content: """;
            font-size: 80px;
            color: var(--accent-color);
            position: absolute;
            top: -10px;
            left: 10px;
            opacity: 0.2;
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .testimonial-author {
            font-weight: bold;
            color: var(--primary-color);
        }

        /* Proceso de trabajo - Mejor semántica con lista ordenada */
        .process-steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 80px;
            counter-reset: step-counter;
        }

        .process-step {
            text-align: center;
            padding: 30px 20px;
            background-color: var(--card-color);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            position: relative;
        }

        .process-step:before {
            counter-increment: step-counter;
            content: counter(step-counter);
            display: inline-block;
            width: 40px;
            height: 40px;
            background-color: var(--primary-color);
            color: var(--white);
            border-radius: 50%;
            line-height: 40px;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .step-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 20px;
        }

        /* Materiales destacados */
        .materials {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 80px;
            flex-wrap: wrap;
        }

        .material-item {
            text-align: center;
            padding: 20px;
            background-color: var(--card-color);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            width: 150px;
        }

        .material-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        /* Skeleton loading */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
            border-radius: 8px;
        }

        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        .skeleton-img {
            height: 160px;
            width: 100%;
        }

        .skeleton-text {
            height: 20px;
            margin-bottom: 10px;
            width: 100%;
        }

        .skeleton-text.short {
            width: 60%;
        }

        /* Notificaciones Toast */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 350px;
        }

        .toast {
            background: var(--card-color);
            border-left: 4px solid var(--success-color);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            padding: 16px;
            margin-bottom: 10px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            animation: slideIn 0.3s ease;
        }

        .toast.error {
            border-left-color: var(--error-color);
        }

        .toast.warning {
            border-left-color: var(--warning-color);
        }

        .toast-icon {
            margin-right: 12px;
            font-size: 1.2rem;
        }

        .toast.success .toast-icon {
            color: var(--success-color);
        }

        .toast.error .toast-icon {
            color: var(--error-color);
        }

        .toast.warning .toast-icon {
            color: var(--warning-color);
        }

        .toast-content {
            flex: 1;
        }

        .toast-close {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: #999;
            margin-left: 10px;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Mejoras para el rendimiento de animaciones */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            
            .logo {
                margin-bottom: 15px;
            }
            
            nav ul {
                justify-content: center;
                flex-wrap: wrap;
                margin-top: 15px;
            }
            
            nav ul li {
                margin: 10px 12px;
            }
            
            .hero {
                padding: 80px 0;
            }
            
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .contact-info {
                flex-direction: column;
                gap: 20px;
            }
            
            .contact-item {
                padding: 15px 20px;
            }
            
            .furniture-categories {
                grid-template-columns: 1fr;
            }
            
            .section-title h2 {
                font-size: 2.2rem;
            }
            
            .about-content {
                grid-template-columns: 1fr;
            }
            
            .budget-form {
                grid-template-columns: 1fr;
            }
            
            .product-details {
                grid-template-columns: 1fr;
            }
            
            .product-form, .gallery-form {
                grid-template-columns: 1fr;
            }
            
            .admin-actions {
                flex-direction: column;
            }

            .furniture-categories.compact {
                grid-template-columns: 1fr;
                max-width: 300px;
            }

            .furniture-categories.single-product {
                max-width: 250px;
            }

            .filters {
                flex-direction: column;
                align-items: center;
            }

            .filter-btn {
                width: 200px;
            }

            .category-img {
                height: 140px;
            }
            
            .category-content {
                padding: 12px;
            }
            
            .category-content h3 {
                font-size: 1.1rem;
            }
            
            .furniture-categories.single-product .category-img {
                height: 100px;
            }

            .toast-container {
                left: 20px;
                right: 20px;
                max-width: none;
            }
        }
        
        @media (max-width: 480px) {
            .hero {
                padding: 60px 0;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .section-title h2 {
                font-size: 1.8rem;
            }
            
            .gallery {
                grid-template-columns: 1fr;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
            }

            .furniture-categories {
                grid-template-columns: 1fr;
                max-width: 300px;
                margin-left: auto;
                margin-right: auto;
            }
            
            .category-img {
                height: 120px;
            }
            
            .furniture-categories.compact .category-img {
                height: 110px;
            }

            .furniture-categories.single-product .category-card {
                max-height: 220px;
            }

            .furniture-categories.single-product .category-img {
                height: 90px;
            }

            .materials {
                gap: 10px;
            }

            .material-item {
                width: 130px;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Botón flotante de WhatsApp -->
    <a href="https://wa.me/5493764362754" class="whatsapp-float" target="_blank" aria-label="Contactar por WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <img src="logo.png" alt="Logo de Fernando Carpintería - Serrucho y martillo cruzados" class="logo-img">
                    <div class="logo-text">FERNANDO<br><span>CARPINTERÍA</span></div>
                </div>
                <nav>
                    <ul>
                        <li><a href="#inicio" class="active">Inicio</a></li>
                        <li><a href="#nosotros">Nosotros</a></li>
                        <li><a href="#muebles">Muebles</a></li>
                        <li><a href="#galeria">Galería</a></li>
                        <li><a href="#proceso">Proceso</a></li>
                        <li><a href="#presupuesto">Presupuesto</a></li>
                        <li><a href="#contacto">Contacto</a></li>
                        <li id="admin-nav" style="display: none;"><a href="#admin">Admin</a></li>
                        <li id="login-nav"><a href="#login">Iniciar Sesión</a></li>
                        <li id="logout-nav" style="display: none;"><a href="#" id="logout-link">Cerrar Sesión</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="inicio">
        <div class="container">
            <h1>Muebles de Calidad Hechos a Medida</h1>
            <p>En Fernando Carpintería creamos muebles únicos y duraderos que transforman tus espacios. Con años de experiencia, combinamos tradición e innovación para ofrecerte lo mejor en diseño y funcionalidad.</p>
            
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Misiones, Argentina</span>
                </div>
                <a href="https://www.instagram.com/fernando_carpinteria.01/" target="_blank" class="contact-item">
                    <i class="fab fa-instagram"></i>
                    <span>@fernando_carpinteria.01</span>
                </a>
                <a href="https://wa.me/5493764362754" target="_blank" class="contact-item">
                    <i class="fab fa-whatsapp"></i>
                    <span>+54 9 3764 36-2754</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Contenido Principal -->
    <main>
        <!-- Sección Sobre Nosotros -->
        <section id="nosotros" class="container">
            <div class="section-title">
                <h2>Sobre Nosotros</h2>
            </div>
            
            <div class="about-content">
                <div class="about-text">
                    <h3>Artesanía con Tradición</h3>
                    <p>Con más de 15 años de experiencia en el rubro, Fernando Carpintería se ha consolidado como referente en la creación de muebles de calidad en Misiones. Nuestro compromiso es ofrecer productos que combinen funcionalidad, durabilidad y diseño.</p>
                    <p>Trabajamos con maderas seleccionadas de primera calidad, aplicando técnicas tradicionales junto con herramientas modernas para garantizar resultados excepcionales en cada proyecto.</p>
                    <p>Nos especializamos en muebles a medida, adaptándonos a las necesidades y espacios de cada cliente, garantizando satisfacción total en cada entrega.</p>
                </div>
                <div class="about-image"></div>
            </div>
        </section>

        <!-- Materiales Destacados -->
        <section class="container">
            <div class="section-title">
                <h2>Materiales de Calidad</h2>
            </div>
            
            <div class="materials">
                <div class="material-item">
                    <div class="material-icon">
                        <i class="fas fa-tree"></i>
                    </div>
                    <h4>Algarrobo</h4>
                </div>
                <div class="material-item">
                    <div class="material-icon">
                        <i class="fas fa-tree"></i>
                    </div>
                    <h4>Pino</h4>
                </div>
                <div class="material-item">
                    <div class="material-icon">
                        <i class="fas fa-tree"></i>
                    </div>
                    <h4>Roble</h4>
                </div>
                <div class="material-item">
                    <div class="material-icon">
                        <i class="fas fa-tree"></i>
                    </div>
                    <h4>Cedro</h4>
                </div>
                <div class="material-item">
                    <div class="material-icon">
                        <i class="fas fa-tree"></i>
                    <h4>Guatambú</h4>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sección de Muebles -->
        <section id="muebles" class="container">
            <div class="section-title">
                <h2>Nuestros Muebles</h2>
            </div>
            
            <!-- Filtros -->
            <div class="filters">
                <button class="filter-btn active" data-filter="all">Todos</button>
                <button class="filter-btn" data-filter="cocina">Cocina</button>
                <button class="filter-btn" data-filter="dormitorio">Dormitorio</button>
                <button class="filter-btn" data-filter="sala">Sala</button>
                <button class="filter-btn" data-filter="exterior">Exterior</button>
            </div>
            
            <!-- Contador de productos -->
            <div class="products-count">
                 Mostrando <?php echo $resultado_muebles->num_rows; ?> producto(s)
            </div>
            
            <div class="furniture-categories" id="furniture-container">
    <?php if($hay_muebles): ?>
        <?php while($mueble = $resultado_muebles->fetch_assoc()): ?>
        <div class="category-card" data-category="<?php echo $mueble['categoria'] ?? 'general'; ?>">
            <?php 
            // Si no hay imagen, usar una por defecto
            $imagen = !empty($mueble['imagen']) ? 'admin/' . $mueble['imagen'] : 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=500';
            ?>
            <img src="<?php echo $imagen; ?>" alt="<?php echo htmlspecialchars($mueble['nombre']); ?>" class="category-img">
            <div class="category-content">
                <h3><?php echo htmlspecialchars($mueble['nombre']); ?></h3>
                <p><?php echo htmlspecialchars(substr($mueble['descripcion'], 0, 100)) . '...'; ?></p>
                <div class="category-price">$<?php echo number_format($mueble['precio'], 0, ',', '.'); ?></div>
                <button class="btn view-details" data-product="<?php echo $mueble['id']; ?>">Ver detalles</button>
            </div>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div style="grid-column: 1/-1; text-align: center; padding: 50px;">
            <h3>Próximamente nuevos muebles</h3>
            <p>Estamos trabajando en nuevas piezas para vos.</p>
        </div>
    <?php endif; ?>
</div>
                <!-- Los productos se cargarán dinámicamente aquí -->
            </div>
        </section>

        <!-- Proceso de Trabajo - Con mejor semántica -->
        <section id="proceso" class="container">
            <div class="section-title">
                <h2>Nuestro Proceso</h2>
            </div>
            
            <div class="process-steps">
                <div class="process-step">
                    <h3>Consulta</h3>
                    <p>Analizamos tus necesidades y espacio disponible para crear el diseño perfecto.</p>
                </div>
                <div class="process-step">
                    <h3>Diseño</h3>
                    <p>Creamos un diseño personalizado que se adapte a tus gustos y requerimientos.</p>
                </div>
                <div class="process-step">
                    <h3>Fabricación</h3>
                    <p>Utilizamos materiales de primera calidad y técnicas artesanales para crear tu mueble.</p>
                </div>
                <div class="process-step">
                    <h3>Entrega</h3>
                    <p>Realizamos la entrega e instalación, garantizando tu completa satisfacción.</p>
                </div>
            </div>
        </section>

        <!-- Galería -->
        <section id="galeria" class="container">
            <div class="section-title">
                <h2>Galería de Trabajos</h2>
            </div>
            
            <div class="gallery" id="gallery-container">
                <!-- Las imágenes de la galería se cargarán dinámicamente aquí -->
            </div>
        </section>

        <!-- Testimonios - Con mejor semántica -->
        <section class="container">
            <div class="section-title">
                <h2>Testimonios de Clientes</h2>
            </div>
            
            <div class="testimonials">
                <div class="testimonial-card">
                    <figure>
                        <blockquote class="testimonial-text">
                            <p>"Quedé maravillado con la calidad de los muebles de Fernando. Superaron todas mis expectativas y el trato fue excelente."</p>
                        </blockquote>
                        <figcaption class="testimonial-author">- Roberto G.</figcaption>
                    </figure>
                </div>
                <div class="testimonial-card">
                    <figure>
                        <blockquote class="testimonial-text">
                            <p>"Encargué una mesa de algarrobo y es exactamente lo que quería. El trabajo impecable y los detalles de terminación son perfectos."</p>
                        </blockquote>
                        <figcaption class="testimonial-author">- María L.</figcaption>
                    </figure>
                </div>
                <div class="testimonial-card">
                    <figure>
                        <blockquote class="testimonial-text">
                            <p>"Recomiendo totalmente a Fernando Carpintería. Hicieron los muebles de mi cocina a medida y quedaron espectaculares."</p>
                        </blockquote>
                        <figcaption class="testimonial-author">- Carlos M.</figcaption>
                    </figure>
                </div>
            </div>
        </section>

        <!-- Sección de Presupuesto -->
        <section id="presupuesto" class="budget-section">
            <div class="container">
                <div class="section-title">
                    <h2>Solicitar Presupuesto</h2>
                </div>
                
                <form class="budget-form" id="budgetForm">
                    <div class="form-group">
                        <label for="name">Nombre completo</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Teléfono</label>
                        <input type="tel" id="phone" name="phone" pattern="[0-9+\-\s()]{10,}" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" autocomplete="email">
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Tipo de mueble</label>
                        <select id="category" name="category" required>
                            <option value="">Seleccione una opción</option>
                            <option value="cocina">Cocina</option>
                            <option value="dormitorio">Dormitorio</option>
                            <option value="sala">Sala de estar</option>
                            <option value="baño">Baño</option>
                            <option value="oficina">Oficina</option>
                            <option value="exterior">Exterior</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>
                    
                    <div class="form-group full-width">
                        <label for="description">Descripción del proyecto</label>
                        <textarea id="description" name="description" placeholder="Describa el mueble que necesita, medidas, materiales preferidos, etc." required></textarea>
                    </div>
                    
                    <div class="form-group full-width">
                        <button type="submit" class="btn-submit" id="submit-btn">
                            <span class="btn-text">Solicitar presupuesto</span>
                            <span class="btn-loading" style="display: none;">Abriendo WhatsApp...</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Sección de Login -->
        <section id="login" class="login-section">
            <div class="container">
                <div class="section-title">
                    <h2>Iniciar Sesión</h2>
                </div>
                
                <form class="login-form" id="loginForm">
                    <div class="form-group">
                        <label for="username">Usuario</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Contraseña</label>
                        <div class="password-container">
                            <input type="password" id="password" name="password" class="password-input" required>
                            <button type="button" class="password-toggle" id="password-toggle" aria-label="Mostrar contraseña">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-group full-width">
                        <button type="submit" class="btn-submit">Iniciar Sesión</button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Sección de Admin -->
        <section id="admin" class="container" style="display: none;">
            <div class="section-title">
                <h2>Panel de Administración</h2>
            </div>
            
            <div class="admin-panel">
                <div class="admin-actions">
                    <button class="btn" id="add-product-btn">Agregar Producto</button>
                    <button class="btn" id="add-gallery-btn">Agregar a Galería</button>
                </div>
                
                <div class="admin-section" id="product-section">
                    <h3>Gestión de Productos</h3>
                    <form class="product-form" id="productForm" style="display: none;">
                        <div class="form-group">
                            <label for="product-name">Nombre del Producto</label>
                            <input type="text" id="product-name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="product-price">Precio</label>
                            <input type="text" id="product-price" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="product-category">Categoría</label>
                            <select id="product-category" required>
                                <option value="cocina">Cocina</option>
                                <option value="dormitorio">Dormitorio</option>
                                <option value="sala">Sala</option>
                                <option value="baño">Baño</option>
                                <option value="oficina">Oficina</option>
                                <option value="exterior">Exterior</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="product-description">Descripción</label>
                            <textarea id="product-description" required></textarea>
                        </div>
                        
                        <!-- Campo para subir archivo de imagen -->
                        <div class="form-group full-width">
                            <div class="file-upload-container">
                                <label class="file-upload-label">Imagen del Producto</label>
                                <div class="file-upload-wrapper">
                                    <input type="text" id="product-image" class="file-upload-input" placeholder="Selecciona una imagen o pega una URL" readonly>
                                    <button type="button" class="file-upload-button" id="product-image-btn">Seleccionar</button>
                                    <input type="file" id="product-image-file" accept="image/*" style="display: none;">
                                </div>
                                <div class="image-preview" id="product-image-preview"></div>
                            </div>
                        </div>
                        
                        <div class="form-group full-width">
                            <button type="submit" class="btn-submit">Guardar Producto</button>
                            <button type="button" class="btn btn-danger" id="cancel-product">Cancelar</button>
                        </div>
                    </form>
                    
                    <div class="product-list" id="product-list">
                        <!-- Lista de productos para administrar -->
                    </div>
                </div>
                
                <div class="admin-section" id="gallery-section">
                    <h3>Gestión de Galería</h3>
                    <form class="gallery-form" id="galleryForm" style="display: none;">
                        <!-- Campo para subir archivo de imagen -->
                        <div class="form-group full-width">
                            <div class="file-upload-container">
                                <label class="file-upload-label">Imagen para Galería</label>
                                <div class="file-upload-wrapper">
                                    <input type="text" id="gallery-image" class="file-upload-input" placeholder="Selecciona una imagen o pega una URL" readonly>
                                    <button type="button" class="file-upload-button" id="gallery-image-btn">Seleccionar</button>
                                    <input type="file" id="gallery-image-file" accept="image/*" style="display: none;">
                                </div>
                                <div class="image-preview" id="gallery-image-preview"></div>
                            </div>
                        </div>
                        
                        <div class="form-group full-width">
                            <button type="submit" class="btn-submit">Agregar a Galería</button>
                            <button type="button" class="btn btn-danger" id="cancel-gallery">Cancelar</button>
                        </div>
                    </form>
                    
                    <div class="gallery-list" id="gallery-list">
                        <!-- Lista de imágenes de la galería para administrar -->
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer id="contacto">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Fernando Carpintería</h3>
                    <p>Especialistas en muebles de calidad hechos a medida. Transformamos tus ideas en realidad con años de experiencia en el rubro.</p>
                    <div class="social-links">
                        <a href="https://www.instagram.com/fernando_carpinteria.01/" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://wa.me/5493764362754" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3>Contacto</h3>
                    <address>
                        <p><i class="fas fa-map-marker-alt"></i> Misiones, Argentina</p>
                        <p><i class="fas fa-phone"></i> <a href="tel:+5493764362754">+54 9 3764 36-2754</a></p>
                        <p><i class="fas fa-envelope"></i> <a href="mailto:fernando.carpinteria@gmail.com">fernando.carpinteria@gmail.com</a></p>
                    </address>
                </div>
                
                <div class="footer-section">
                    <h3>Horario de Atención</h3>
                    <p>Lunes a Viernes: 8:00 - 18:00</p>
                    <p>Sábados: 8:00 - 13:00</p>
                    <p>Domingos: Cerrado</p>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; 2025 Fernando Carpintería. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Modal para detalles de productos -->
    <div class="modal" id="productModal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <div class="product-details" id="productDetails">
                <!-- Los detalles del producto se cargarán aquí dinámicamente -->
            </div>
        </div>
    </div>

    <!-- Modal para galería -->
    <div class="gallery-modal" id="galleryModal">
        <div class="gallery-modal-content">
            <span class="close-gallery">&times;</span>
            <img src="" alt="" class="gallery-modal-img">
            <button class="gallery-nav prev">&#10094;</button>
            <button class="gallery-nav next">&#10095;</button>
        </div>
    </div>

    <!-- Contenedor para notificaciones -->
    <div class="toast-container" id="toast-container"></div>

   <script>
// ===== VARIABLES GLOBALES =====
let products = [];
let gallery = [];

// Pasar datos de PHP a JavaScript
<?php
// Reiniciar el puntero del resultado de muebles para usarlo en JavaScript
if(isset($resultado_muebles)) {
    $resultado_muebles->data_seek(0); // Volver al principio
    $productos_js = array();
    while($row = $resultado_muebles->fetch_assoc()) {
        $productos_js[] = $row;
    }
} else {
    $productos_js = array();
}
?>
window.productsFromPHP = <?php echo json_encode($productos_js); ?>;
products = window.productsFromPHP;

// Cargar galería del localStorage
const initialGallery = [
    "https://images.unsplash.com/photo-1555041469-a586c61ea9bc?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80",
    "https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80",
    "https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80",
    "https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80"
];
gallery = JSON.parse(localStorage.getItem('gallery')) || initialGallery;

// ===== CONFIGURACIÓN =====
const AUTH_CONFIG = {
    username: "admin",
    password: "fernando123"
};

// ===== SISTEMA DE NOTIFICACIONES =====
function showToast(message, type = 'success', duration = 5000) {
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    
    const icons = {
        success: 'fas fa-check-circle',
        error: 'fas fa-exclamation-circle',
        warning: 'fas fa-exclamation-triangle'
    };
    
    toast.innerHTML = `
        <div class="toast-icon">
            <i class="${icons[type]}"></i>
        </div>
        <div class="toast-content">${message}</div>
        <button class="toast-close">&times;</button>
    `;
    
    container.appendChild(toast);
    
    toast.querySelector('.toast-close').addEventListener('click', () => {
        toast.remove();
    });
    
    setTimeout(() => {
        if (toast.parentNode) {
            toast.remove();
        }
    }, duration);
}

// ===== PASSWORD TOGGLE =====
function setupPasswordToggle() {
    const passwordInput = document.getElementById('password');
    const passwordToggle = document.getElementById('password-toggle');
    const passwordIcon = passwordToggle.querySelector('i');

    passwordToggle.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        
        if (type === 'text') {
            passwordIcon.className = 'fas fa-eye-slash';
            passwordToggle.setAttribute('aria-label', 'Ocultar contraseña');
        } else {
            passwordIcon.className = 'fas fa-eye';
            passwordToggle.setAttribute('aria-label', 'Mostrar contraseña');
        }
    });

    passwordToggle.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            passwordToggle.click();
        }
    });
}

// ===== AUTENTICACIÓN =====
function isAuthenticated() {
    return localStorage.getItem('authenticated') === 'true';
}

function login(username, password) {
    if (username === AUTH_CONFIG.username && password === AUTH_CONFIG.password) {
        localStorage.setItem('authenticated', 'true');
        updateUI();
        showToast('Inicio de sesión exitoso', 'success');
        return true;
    }
    return false;
}

function logout() {
    localStorage.removeItem('authenticated');
    updateUI();
    showToast('Sesión cerrada correctamente', 'success');
}

function updateUI() {
    const isAuth = isAuthenticated();
    const adminNav = document.getElementById('admin-nav');
    const loginNav = document.getElementById('login-nav');
    const logoutNav = document.getElementById('logout-nav');
    const adminSection = document.getElementById('admin');
    const loginSection = document.getElementById('login');
    
    if (isAuth) {
        adminNav.style.display = 'block';
        loginNav.style.display = 'none';
        logoutNav.style.display = 'block';
        adminSection.style.display = 'block';
        loginSection.style.display = 'none';
        
        // Cargar listas de admin
        loadProductList();
        loadGalleryList();
    } else {
        adminNav.style.display = 'none';
        loginNav.style.display = 'block';
        logoutNav.style.display = 'none';
        adminSection.style.display = 'none';
        loginSection.style.display = 'block';
    }
}

// ===== FUNCIONES DE UTILIDAD =====
function formatPrice(price) {
    if (!price) return '0';
    return price.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function truncateText(text, maxLength) {
    if (!text) return '';
    return text.length > maxLength ? text.substring(0, maxLength) + '...' : text;
}

function escapeHTML(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function updateProductsCount(count) {
    const countElement = document.querySelector('.products-count');
    if (countElement) {
        const plural = count === 1 ? '' : 's';
        countElement.textContent = `Mostrando ${count} producto${plural}`;
    }
}

function adjustLayoutByProductCount(count) {
    const container = document.getElementById('furniture-container');
    if (!container || !container.parentElement) return;
    
    const parent = container.parentElement;
    parent.classList.remove('compact', 'single-row', 'single-product');
    
    if (count === 1) {
        parent.classList.add('single-product');
    } else if (count <= 3) {
        parent.classList.add('compact');
    }
    
    if (count <= 2) {
        parent.classList.add('single-row');
    }
}

function animateCards() {
    const cards = document.querySelectorAll('.category-card');
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.5s, transform 0.5s';
        observer.observe(card);
    });
}

// ===== FUNCIONES PRINCIPALES =====
function loadProducts(filter = 'all') {
    const container = document.getElementById('furniture-container');
    if (!container) return;
    
    // Mostrar skeleton loading
    container.innerHTML = `
        <div class="category-card">
            <div class="skeleton skeleton-img"></div>
            <div class="category-content">
                <div class="skeleton skeleton-text"></div>
                <div class="skeleton skeleton-text short"></div>
                <div class="skeleton skeleton-text" style="height: 60px;"></div>
                <div class="skeleton skeleton-text short"></div>
            </div>
        </div>
        <div class="category-card">
            <div class="skeleton skeleton-img"></div>
            <div class="category-content">
                <div class="skeleton skeleton-text"></div>
                <div class="skeleton skeleton-text short"></div>
                <div class="skeleton skeleton-text" style="height: 60px;"></div>
                <div class="skeleton skeleton-text short"></div>
            </div>
        </div>
    `;
    
    setTimeout(() => {
        container.innerHTML = '';
        
        const allProducts = window.productsFromPHP || [];
        const filteredProducts = filter === 'all' 
            ? allProducts 
            : allProducts.filter(product => product.categoria === filter);
        
        if (filteredProducts.length === 0) {
            container.innerHTML = `
                <div style="grid-column: 1/-1; text-align: center; padding: 50px;">
                    <h3>No hay productos disponibles</h3>
                    <p>Próximamente tendremos novedades para vos.</p>
                </div>
            `;
            updateProductsCount(0);
            return;
        }
        
        filteredProducts.forEach(product => {
            let imagen = 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=500';
            if (product.imagen) {
                imagen = product.imagen.startsWith('http') ? product.imagen : 'admin/' + product.imagen;
            }
            
            const productCard = document.createElement('div');
            productCard.className = 'category-card';
            productCard.setAttribute('data-category', product.categoria || 'general');
            productCard.innerHTML = `
                <img src="${escapeHTML(imagen)}" alt="${escapeHTML(product.nombre)}" class="category-img" loading="lazy">
                <div class="category-content">
                    <h3>${escapeHTML(product.nombre)}</h3>
                    <p>${escapeHTML(truncateText(product.descripcion, 100))}</p>
                    <div class="category-price">$${formatPrice(product.precio)}</div>
                    <button class="btn view-details" data-product="${product.id}">Ver detalles</button>
                </div>
            `;
            container.appendChild(productCard);
        });
        
        adjustLayoutByProductCount(filteredProducts.length);
        updateProductsCount(filteredProducts.length);
        animateCards();
        
    }, 500);
}

function loadGallery() {
    const container = document.getElementById('gallery-container');
    if (!container) return;
    
    container.innerHTML = '';
    
    gallery.forEach((imageUrl, index) => {
        const galleryItem = document.createElement('img');
        galleryItem.className = 'gallery-item';
        galleryItem.src = imageUrl;
        galleryItem.alt = `Trabajo de carpintería ${index + 1}`;
        galleryItem.setAttribute('data-index', index);
        galleryItem.loading = 'lazy';
        container.appendChild(galleryItem);
    });
}

function loadProductList() {
    const container = document.getElementById('product-list');
    if (!container) return;
    
    container.innerHTML = '';
    
    const allProducts = window.productsFromPHP || [];
    
    allProducts.forEach(product => {
        let imagen = 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=500';
        if (product.imagen) {
            imagen = product.imagen.startsWith('http') ? product.imagen : 'admin/' + product.imagen;
        }
        
        const productItem = document.createElement('div');
        productItem.className = 'product-item';
        productItem.innerHTML = `
            <img src="${escapeHTML(imagen)}" alt="${escapeHTML(product.nombre)}">
            <div class="product-info-admin">
                <h4>${escapeHTML(product.nombre)}</h4>
                <p>$${formatPrice(product.precio)}</p>
                <small>ID: ${product.id}</small>
            </div>
            <div class="product-actions">
                <a href="admin/editar_mueble.php?id=${product.id}" class="btn">✏ Editar</a>
                <a href="admin/eliminar_mueble.php?id=${product.id}" class="btn btn-danger" onclick="return confirm('¿Eliminar este producto?')">🗑 Eliminar</a>
            </div>
        `;
        container.appendChild(productItem);
    });
}

function loadGalleryList() {
    const container = document.getElementById('gallery-list');
    if (!container) return;
    
    container.innerHTML = '';
    
    gallery.forEach((imageUrl, index) => {
        const galleryItem = document.createElement('div');
        galleryItem.className = 'gallery-item-admin';
        galleryItem.innerHTML = `
            <img src="${imageUrl}" alt="Imagen de galería">
            <div class="gallery-info-admin">
                <p>Imagen ${index + 1}</p>
            </div>
            <div class="gallery-actions">
                <button class="btn btn-danger delete-gallery" data-index="${index}">Eliminar</button>
            </div>
        `;
        container.appendChild(galleryItem);
    });
}

function showProductDetails(product) {
    const modal = document.getElementById('productModal');
    const productDetails = document.getElementById('productDetails');
    if (!modal || !productDetails) return;
    
    let imagen = 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=500';
    if (product.imagen) {
        imagen = product.imagen.startsWith('http') ? product.imagen : 'admin/' + product.imagen;
    }
    
    productDetails.innerHTML = `
        <img src="${escapeHTML(imagen)}" alt="${escapeHTML(product.nombre)}" class="product-image">
        <div class="product-info">
            <h3>${escapeHTML(product.nombre)}</h3>
            <div class="product-price">$${formatPrice(product.precio)}</div>
            <p>${escapeHTML(product.descripcion)}</p>
            <a href="#presupuesto" class="btn">Solicitar presupuesto</a>
        </div>
    `;
    
    modal.style.display = 'flex';
}

function openGalleryModal(index) {
    const modal = document.getElementById('galleryModal');
    const modalImg = document.querySelector('.gallery-modal-img');
    if (!modal || !modalImg) return;
    
    modalImg.src = gallery[index];
    modalImg.alt = `Trabajo de carpintería ${index + 1}`;
    modal.style.display = 'flex';
    
    const prevBtn = document.querySelector('.gallery-nav.prev');
    const nextBtn = document.querySelector('.gallery-nav.next');
    
    if (prevBtn) {
        prevBtn.onclick = function() {
            const newIndex = (index - 1 + gallery.length) % gallery.length;
            openGalleryModal(newIndex);
        };
    }
    
    if (nextBtn) {
        nextBtn.onclick = function() {
            const newIndex = (index + 1) % gallery.length;
            openGalleryModal(newIndex);
        };
    }
}

function addGalleryItem(imageUrl) {
    gallery.push(imageUrl);
    localStorage.setItem('gallery', JSON.stringify(gallery));
    loadGallery();
    if (isAuthenticated()) {
        loadGalleryList();
    }
    showToast('Imagen agregada a la galería correctamente', 'success');
}

function deleteGalleryItem(index) {
    if (confirm('¿Estás seguro de que quieres eliminar esta imagen?')) {
        gallery.splice(index, 1);
        localStorage.setItem('gallery', JSON.stringify(gallery));
        loadGallery();
        if (isAuthenticated()) {
            loadGalleryList();
        }
        showToast('Imagen eliminada de la galería', 'success');
    }
}

// ===== FILE UPLOAD =====
function setupFileUpload(inputFileId, inputTextId, previewId, buttonId) {
    const fileInput = document.getElementById(inputFileId);
    const textInput = document.getElementById(inputTextId);
    const preview = document.getElementById(previewId);
    const button = document.getElementById(buttonId);
    
    if (!fileInput || !textInput || !preview || !button) return { getImageUrl: () => '', clearForm: () => {} };
    
    button.addEventListener('click', function() {
        fileInput.click();
    });
    
    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const file = this.files[0];
            textInput.value = file.name;
            
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" alt="Vista previa">`;
                textInput.dataset.tempUrl = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });
    
    textInput.addEventListener('input', function() {
        if (this.value && this.value.startsWith('http')) {
            preview.innerHTML = `<img src="${this.value}" alt="Vista previa" onerror="this.style.display='none'">`;
            delete this.dataset.tempUrl;
        } else if (!this.value) {
            preview.innerHTML = '';
        }
    });
    
    function getImageUrl() {
        if (textInput.dataset.tempUrl) {
            return textInput.dataset.tempUrl;
        } else {
            return textInput.value;
        }
    }
    
    function clearForm() {
        fileInput.value = '';
        textInput.value = '';
        preview.innerHTML = '';
        delete textInput.dataset.tempUrl;
        textInput.classList.remove('error');
    }
    
    return { getImageUrl, clearForm };
}

// ===== INICIALIZACIÓN =====
document.addEventListener('DOMContentLoaded', function() {
    setupPasswordToggle();

    const productUpload = setupFileUpload(
        'product-image-file', 
        'product-image', 
        'product-image-preview', 
        'product-image-btn'
    );
    
    const galleryUpload = setupFileUpload(
        'gallery-image-file', 
        'gallery-image', 
        'gallery-image-preview', 
        'gallery-image-btn'
    );
    
    // Cargar productos y galería
    loadProducts();
    loadGallery();
    updateUI();
    
    // Navegación suave
    document.querySelectorAll('nav a, .btn').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            if (this.getAttribute('href') && this.getAttribute('href').startsWith('#')) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                    
                    document.querySelectorAll('nav a').forEach(link => {
                        link.classList.remove('active');
                    });
                    this.classList.add('active');
                }
            }
        });
    });
    
    // Scroll spy
    function updateActiveNav() {
        const sections = document.querySelectorAll('section');
        const navLinks = document.querySelectorAll('nav a[href^="#"]');
        
        let currentSection = '';
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop - 100;
            if (window.scrollY >= sectionTop) {
                currentSection = section.getAttribute('id');
            }
        });
        
        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === `#${currentSection}`) {
                link.classList.add('active');
            }
        });
    }
    
    window.addEventListener('scroll', updateActiveNav);
    
    // Delegación de eventos para productos
    document.getElementById('furniture-container').addEventListener('click', function(e) {
        if (e.target.classList.contains('view-details') || e.target.closest('.view-details')) {
            const button = e.target.classList.contains('view-details') ? e.target : e.target.closest('.view-details');
            const productId = parseInt(button.getAttribute('data-product'));
            const product = products.find(p => p.id === productId);
            
            if (product) {
                showProductDetails(product);
            }
        }
    });
    
    // Delegación de eventos para eliminar galería
    document.getElementById('gallery-list').addEventListener('click', function(e) {
        if (e.target.classList.contains('delete-gallery') || e.target.closest('.delete-gallery')) {
            const button = e.target.classList.contains('delete-gallery') ? e.target : e.target.closest('.delete-gallery');
            const index = parseInt(button.getAttribute('data-index'));
            deleteGalleryItem(index);
        }
    });
    
    // Delegación de eventos para galería
    document.getElementById('gallery-container').addEventListener('click', function(e) {
        if (e.target.classList.contains('gallery-item')) {
            const index = parseInt(e.target.getAttribute('data-index'));
            openGalleryModal(index);
        }
    });
    
    // Formulario de login
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const username = document.getElementById('username').value;
        const password = document.getElementById('password').value;
        
        if (login(username, password)) {
            document.getElementById('username').value = '';
            document.getElementById('password').value = '';
        } else {
            showToast('Usuario o contraseña incorrectos', 'error');
        }
    });
    
    // Cerrar sesión
    document.getElementById('logout-link').addEventListener('click', function(e) {
        e.preventDefault();
        logout();
    });
    
    // Formulario de presupuesto
    document.getElementById('budgetForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitBtn = document.getElementById('submit-btn');
        const btnText = submitBtn.querySelector('.btn-text');
        const btnLoading = submitBtn.querySelector('.btn-loading');
        
        btnText.style.display = 'none';
        btnLoading.style.display = 'inline';
        submitBtn.disabled = true;
        
        try {
            await new Promise(resolve => setTimeout(resolve, 1500));
            
            const name = document.getElementById('name').value;
            const phone = document.getElementById('phone').value;
            const email = document.getElementById('email').value;
            const category = document.getElementById('category').value;
            const description = document.getElementById('description').value;
            
            const message = `Hola, soy ${name}. Estoy interesado en muebles de ${category}. ${description}. Mi teléfono es ${phone}.`;
            const encodedMessage = encodeURIComponent(message);
            
            window.open(`https://wa.me/5493764362754?text=${encodedMessage}`, '_blank');
            
            showToast('Formulario enviado correctamente. Redirigiendo a WhatsApp...', 'success');
            this.reset();
            
        } catch (error) {
            showToast('Error al enviar el formulario. Por favor, intenta nuevamente.', 'error');
        } finally {
            btnText.style.display = 'inline';
            btnLoading.style.display = 'none';
            submitBtn.disabled = false;
        }
    });
    
    // Modales
    const modal = document.getElementById('productModal');
    const closeModal = document.querySelector('.close-modal');
    
    if (closeModal) {
        closeModal.addEventListener('click', function() {
            modal.style.display = 'none';
        });
    }
    
    window.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
    
    const galleryModal = document.getElementById('galleryModal');
    const closeGallery = document.querySelector('.close-gallery');
    
    if (closeGallery) {
        closeGallery.addEventListener('click', function() {
            galleryModal.style.display = 'none';
        });
    }
    
    window.addEventListener('click', function(e) {
        if (e.target === galleryModal) {
            galleryModal.style.display = 'none';
        }
    });
    
    // Filtros de productos
    document.querySelectorAll('.filter-btn').forEach(button => {
        button.addEventListener('click', function() {
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            this.classList.add('active');
            const filter = this.getAttribute('data-filter');
            loadProducts(filter);
        });
    });
    
    // Panel de administración
    document.getElementById('add-product-btn').addEventListener('click', function() {
        window.location.href = 'admin/crear_mueble.php';
    });
    
    document.getElementById('add-gallery-btn').addEventListener('click', function() {
        document.getElementById('galleryForm').style.display = 'grid';
    });
    
    document.getElementById('cancel-product').addEventListener('click', function() {
        document.getElementById('productForm').style.display = 'none';
        document.getElementById('productForm').reset();
        if (productUpload && productUpload.clearForm) productUpload.clearForm();
    });
    
    document.getElementById('cancel-gallery').addEventListener('click', function() {
        document.getElementById('galleryForm').style.display = 'none';
        document.getElementById('galleryForm').reset();
        if (galleryUpload && galleryUpload.clearForm) galleryUpload.clearForm();
    });
    
    // Formulario de galería
    document.getElementById('galleryForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const imageUrl = galleryUpload.getImageUrl();
        
        if (!imageUrl) {
            showToast('Por favor, selecciona una imagen para la galería', 'error');
            return;
        }
        
        addGalleryItem(imageUrl);
        this.style.display = 'none';
        this.reset();
        galleryUpload.clearForm();
    });
});
</script>