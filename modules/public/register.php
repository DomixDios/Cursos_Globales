<?php $pageTitle = 'Registro'; ?>
<section class="container py-5" style="max-width:480px;">
    <h2 class="mb-4 fw-bold">Crear cuenta</h2>
    <?php if ($registerError): ?>
        <div class="alert alert-danger py-2"><?= $registerError ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label class="form-label small">Nombre completo</label>
            <input type="text" name="full_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label small">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label small">Contraseña</label>
            <input type="password" name="password" class="form-control" minlength="6" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Registrarse</button>
        <p class="text-center small mt-3">?Ya tienes cuenta? <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Ingresa</a></p>
    </form>
</section>
