<?php
/*
  Formulario de contacto: index.php?p=contacta
  Se procesa en actions.php (action=contact).
*/
?>
<section class="py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="row gx-4 gx-lg-5 align-items-center">
            <div class="col-md-6">
                <div class="small mb-1">Modo Diario</div>
                <h1 class="display-5 fw-bolder">Contacta con nosotros</h1>
                <p class="lead">Cumplimenta el formulario para contactar</p>
                <form action="actions.php" method="POST">
                    <?= csrf_campo() ?>
                    <input type="hidden" name="action" value="contact">
                    <input class="form-control mb-3" type="text" name="nombre" maxlength="40" placeholder="Nombre *" required>
                    <input class="form-control mb-3" type="text" name="apellidos" maxlength="80" placeholder="Apellidos *" required>
                    <input class="form-control mb-3" type="email" name="email" maxlength="100" placeholder="Correo electrónico *" required>
                    <textarea class="form-control mb-3" name="comentarios" rows="4" placeholder="Indica aquí tus comentarios *" required></textarea>
                    <p><b>Envía tu consulta</b>:</p>
                    <div class="d-flex gap-2">
                        <button class="btn btn-dark" type="submit" title="Enviar"><i class="bi bi-arrow-right"></i> Enviar</button>
                        <button class="btn btn-outline-dark" type="reset" title="Restablecer"><i class="bi bi-eraser"></i> Restablecer</button>
                    </div>
                    <div class="small mt-3">Al enviar tu consulta, aceptas nuestras Condiciones de uso. <a href="index.php" class="link-dark">¿No lo tienes claro? <b>Volver a Inicio</b></a>.</div>
                </form>
            </div>
            <div class="col-md-6"><img class="card-img-top mt-5 mt-md-0" src="https://dummyimage.com/600x700/dee2e6/6c757d.jpg" alt="Contacto" /></div>
        </div>
    </div>
</section>
