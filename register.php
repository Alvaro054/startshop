<?php
/*
  Vista de registro: index.php?p=registro
  El formulario se procesa en actions.php (action=register).
*/
?>
<section class="py-5">
    <div class="container px-4 px-lg-5 my-4">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="small mb-1">Modo Diario</div>
                <h1 class="display-6 fw-bolder mb-4">Crear cuenta</h1>
                <form action="actions.php" method="POST">
                    <?= csrf_campo() ?>
                    <input type="hidden" name="action" value="register">
                    <div class="mb-3">
                        <label class="form-label" for="nombre">Nombre</label>
                        <input class="form-control" type="text" id="nombre" name="nombre" maxlength="100" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="email">Correo electrónico</label>
                        <input class="form-control" type="email" id="email" name="email" maxlength="255" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Contraseña (mín. 6 caracteres)</label>
                        <input class="form-control" type="password" id="password" name="password" minlength="6" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password2">Repite la contraseña</label>
                        <input class="form-control" type="password" id="password2" name="password2" minlength="6" required>
                    </div>
                    <button class="btn btn-dark w-100" type="submit"><i class="bi-person-plus me-1"></i>Registrarse</button>
                </form>
                <p class="mt-3 small">¿Ya tienes cuenta? <a href="index.php?p=login" class="link-dark fw-bold">Inicia sesión</a></p>
            </div>
        </div>
    </div>
</section>
