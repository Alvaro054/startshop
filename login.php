<?php
/*
  Vista de inicio de sesión: index.php?p=login
  El formulario se procesa en actions.php (action=login).
*/
?>
<section class="py-5">
    <div class="container px-4 px-lg-5 my-4">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="small mb-1">Modo Diario</div>
                <h1 class="display-6 fw-bolder mb-4">Iniciar sesión</h1>
                <form action="actions.php" method="POST">
                    <?= csrf_campo() ?>
                    <input type="hidden" name="action" value="login">
                    <div class="mb-3">
                        <label class="form-label" for="email">Correo electrónico</label>
                        <input class="form-control" type="email" id="email" name="email" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Contraseña</label>
                        <input class="form-control" type="password" id="password" name="password" required>
                    </div>
                    <button class="btn btn-dark w-100" type="submit"><i class="bi-box-arrow-in-right me-1"></i>Entrar</button>
                </form>
                <p class="mt-3 small">¿No tienes cuenta? <a href="index.php?p=registro" class="link-dark fw-bold">Regístrate</a></p>
            </div>
        </div>
    </div>
</section>
