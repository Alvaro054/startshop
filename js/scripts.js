/*!
* Start Bootstrap - Shop Item v5.0.6 (https://startbootstrap.com/template/shop-item)
* Copyright 2013-2023 Start Bootstrap
* Licensed under MIT (https://github.com/StartBootstrap/startbootstrap-shop-item/blob/master/LICENSE)
*/
// This file is intentionally blank
// Use this file to add JavaScript to your project

// Cambiar entre modo claro y oscuro


document.addEventListener("DOMContentLoaded", function () {


    console.log("JavaScript del modo oscuro cargado correctamente");

    const boton = document.getElementById("boton-tema");
    const texto = document.getElementById("texto-tema");

    if (!boton || !texto) return;

    boton.addEventListener("click", function () {

        const html = document.documentElement;

        const temaActual = html.getAttribute("data-theme");
        const nuevoTema = temaActual === "oscuro" ? "claro" : "oscuro";

        // Aplicar el nuevo tema
        html.setAttribute("data-theme", nuevoTema);

        // Guardarlo durante 180 días
        document.cookie = "startshop_tema=" + nuevoTema +
            "; Path=/; Max-Age=15552000; SameSite=Lax";

        // Cambiar texto del botón
        texto.textContent = nuevoTema === "oscuro"
            ? "Modo claro"
            : "Modo oscuro";

        // Cambiar icono
        const icono = boton.querySelector("i");

        if (icono) {
            icono.className = nuevoTema === "oscuro"
                ? "bi bi-sun-fill"
                : "bi bi-moon-fill";
        }

    });

});