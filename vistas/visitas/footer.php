<!-- MODERN FOOTER -->
<footer class="modern-footer mt-5">
    <div class="container-fluid">
        <!-- Main Footer Content -->
        <div class="row g-4 py-5">

            <!-- Brand Section -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand mb-4">
                    <img src="<?= BASE_URL ?>vistas/Imagenes/Logo.png" alt="Logo" class="footer-logo mb-3">
                    <h5 class="fw-bold text-white">Iglesia de Dios</h5>
                    <p class="text-light-gray mb-0">Bienvenido a nuestro portal. Conoce m&aacute;s sobre nuestra iglesia y
                        &uacute;nete a nuestra comunidad.</p>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-4 col-md-6">
                <h6 class="footer-title">Accesos R&aacute;pidos</h6>
                <ul class="footer-links">
                    <li><a href="<?= BASE_URL ?>index.php"><i class="bi bi-house-door-fill"></i> Inicio</a></li>
                    <li><a href="<?= BASE_URL ?>acerca_de"><i class="bi bi-info-circle-fill"></i> Acerca de</a></li>
                </ul>
            </div>

            <!-- Social Media -->
            <div class="col-lg-4 col-md-12">
                <h6 class="footer-title">S&iacute;guenos</h6>
                <div class="social-links mb-4">
                    <a href="https://www.facebook.com/IDIGLESIADEDIOS" target="_blank" class="social-btn"
                        title="Facebook Oficial">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="https://www.facebook.com/iglesiadedios.or" target="_blank" class="social-btn"
                        title="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="https://www.youtube.com/channel/UCCHnJYVo2t9Epu3Pr3UkHxw" target="_blank"
                        class="social-btn" title="YouTube Oficial">
                        <i class="bi bi-youtube"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom py-4">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="mb-0 text-light-gray">&copy; <?= date('Y') ?> Iglesia de Dios. Todos los derechos
                        reservados.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0 text-light-gray">
                        <i class="bi bi-code-slash me-1"></i> Desarrollado por <span class="text-gold">
                            Fernando
                            Pe&ntilde;ate</span>
                            <br>
                            <i class="bi bi-code-slash me-1"></i>   <span class="text-gold">
                                Daniel Martir
                            </span>
                            <br>
                            <i class="bi bi-code-slash me-1"></i>   <span class="text-gold">
                                Rudy valiente
                            </span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</footer>

<style>
    /* ===== MODERN FOOTER DESIGN ===== */
    .modern-footer {
        background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
        position: relative;
        overflow: hidden;
        margin-top: 0 !important;
    }

    /* Make footer full-width like header */
    .modern-footer .container-fluid {
        padding-left: 0;
        padding-right: 0;
        max-width: 100%;
    }

    /* Add padding back to inner content */
    .modern-footer .row {
        padding-left: 2rem;
        padding-right: 2rem;
    }

    .modern-footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent 0%, rgba(251, 191, 36, 0.5) 50%, transparent 100%);
    }

    .modern-footer::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(116, 29, 45, 0.1) 0%, transparent 70%);
        pointer-events: none;
    }

    .footer-brand .footer-logo {
        height: 50px;
        width: auto;
        filter: brightness(1.2) drop-shadow(0 4px 12px rgba(251, 191, 36, 0.3));
    }

    .footer-title {
        color: #fbbf24;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        font-size: 0.875rem;
        margin-bottom: 1.5rem;
        position: relative;
        padding-bottom: 0.75rem;
    }

    .footer-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 2px;
        background: linear-gradient(90deg, #fbbf24 0%, transparent 100%);
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 0.75rem;
    }

    .footer-links a {
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        font-size: 0.938rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .footer-links a i {
        font-size: 1rem;
        transition: transform 0.3s ease;
    }

    .footer-links a:hover {
        color: #fbbf24;
        transform: translateX(5px);
    }

    .footer-links a:hover i {
        transform: scale(1.15);
    }

    .social-links {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .social-btn {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        color: rgba(255, 255, 255, 0.8);
        font-size: 1.25rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
    }

    .social-btn:hover {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        border-color: #fbbf24;
        color: #1f2937;
        transform: translateY(-4px) scale(1.05);
        box-shadow: 0 8px 24px rgba(251, 191, 36, 0.3);
    }

    .text-light-gray {
        color: rgba(255, 255, 255, 0.6);
    }

    .text-gold {
        color: #fbbf24;
        font-weight: 600;
    }

    .footer-bottom {
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        background: rgba(0, 0, 0, 0.2);
    }

    /* Responsive Footer */
    @media (max-width: 768px) {
        .modern-footer {
            text-align: center;
        }

        .footer-title::after {
            left: 50%;
            transform: translateX(-50%);
        }

        .footer-links a {
            justify-content: center;
        }

        .social-links {
            justify-content: center;
        }
    }

    @media (max-width: 575.98px) {
        .modern-footer .row {
            padding-top: 2rem !important;
            padding-bottom: 2rem !important;
        }

        .footer-brand .footer-logo {
            height: 40px;
        }

        .social-btn {
            width: 44px;
            height: 44px;
            font-size: 1.125rem;
        }
    }
</style>

<script>
    // Animate footer on scroll into view
    document.addEventListener('DOMContentLoaded', function () {
        const footer = document.querySelector('.modern-footer');
        if (footer) {
            const footerObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        footer.style.opacity = '0';
                        footer.style.transform = 'translateY(20px)';
                        setTimeout(() => {
                            footer.style.transition = 'all 0.6s ease-out';
                            footer.style.opacity = '1';
                            footer.style.transform = 'translateY(0)';
                        }, 100);
                        footerObserver.unobserve(footer);
                    }
                });
            }, { threshold: 0.1 });

            footerObserver.observe(footer);
        }
    });
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>