// lancegonzalez.com, ronda 2. Todo es mejora progresiva: sin JS, el menú,
// las dos pestañas y el formulario se ven y funcionan.
(function () {
  // Menú móvil: botón con aria-expanded, foco al primer enlace, cierra con Esc o al tocar fuera.
  var btn = document.querySelector(".menu-btn");
  var nav = btn && document.getElementById(btn.getAttribute("aria-controls"));
  if (btn && nav) {
    var cerrar = function (devolverFoco) {
      btn.setAttribute("aria-expanded", "false");
      nav.classList.remove("abierto");
      if (devolverFoco) btn.focus();
    };
    btn.addEventListener("click", function () {
      var abre = btn.getAttribute("aria-expanded") !== "true";
      btn.setAttribute("aria-expanded", String(abre));
      nav.classList.toggle("abierto", abre);
      if (abre) nav.querySelector("a").focus();
    });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && btn.getAttribute("aria-expanded") === "true") cerrar(true);
    });
    document.addEventListener("click", function (e) {
      if (btn.getAttribute("aria-expanded") === "true" && !nav.contains(e.target) && !btn.contains(e.target)) cerrar(false);
    });
  }

  // Pestañas (Fotografía): flechas, Inicio y Fin; el hash #comercial abre esa pestaña.
  document.querySelectorAll("[role=tablist]").forEach(function (lista) {
    var tabs = [].slice.call(lista.querySelectorAll("[role=tab]"));
    var activar = function (tab, foco) {
      tabs.forEach(function (t) {
        var si = t === tab;
        t.setAttribute("aria-selected", String(si));
        t.tabIndex = si ? 0 : -1;
        document.getElementById(t.getAttribute("aria-controls")).hidden = !si;
      });
      if (foco) tab.focus();
    };
    tabs.forEach(function (t, i) {
      t.addEventListener("click", function () { activar(t); history.replaceState(null, "", "#" + t.dataset.hash); });
      t.addEventListener("keydown", function (e) {
        var n = { ArrowRight: i + 1, ArrowLeft: i - 1, Home: 0, End: tabs.length - 1 }[e.key];
        if (n === undefined) return;
        e.preventDefault();
        activar(tabs[(n + tabs.length) % tabs.length], true);
      });
    });
    var inicial = tabs.filter(function (t) { return "#" + t.dataset.hash === location.hash; })[0] || tabs[0];
    activar(inicial);
  });

  // Video: carga el embed solo al darle play. data-video vacío = enlace pendiente de Lance.
  document.querySelectorAll(".video").forEach(function (v) {
    var play = v.querySelector(".play");
    play.addEventListener("click", function () {
      var url = v.dataset.video;
      var caja = document.createElement("div");
      caja.className = "embed";
      if (url) {
        var f = document.createElement("iframe");
        f.src = url + (url.indexOf("?") < 0 ? "?" : "&") + "autoplay=1";
        f.title = play.getAttribute("aria-label");
        f.allow = "autoplay; fullscreen; picture-in-picture";
        f.allowFullscreen = true;
        caja.appendChild(f);
      } else {
        caja.textContent = v.dataset.pendiente || "[Vimeo/YouTube]";
        caja.tabIndex = -1;
      }
      v.replaceChildren(caja);
      caja.focus && caja.focus();
    });
  });

  // Formulario de reserva: errores en texto junto a cada campo y un resumen arriba.
  // Los textos de error viven en el HTML, así cada idioma trae los suyos.
  document.querySelectorAll("form.reserva").forEach(function (form) {
    var resumen = form.querySelector(".resumen");
    var enviado = document.getElementById(form.dataset.enviado);
    var valido = {
      type: function (v) { return v !== ""; },
      name: function (v) { return v.trim().length > 1; },
      contact: function (v) {
        v = v.trim();
        return v.indexOf("@") > -1 ? /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) : v.replace(/\D/g, "").length >= 7;
      }
    };
    var revisar = function () {
      var malos = [];
      Object.keys(valido).forEach(function (n) {
        var c = form.elements[n], err = document.getElementById(c.id + "-err");
        var ok = valido[n](c.value);
        c.setAttribute("aria-invalid", String(!ok));
        err.hidden = ok;
        if (!ok) malos.push(c);
      });
      return malos;
    };
    // El tema envía el formulario por admin-post.php (POST normal). El servidor valida igual y vuelve con #enviado o #error.
    form.addEventListener("submit", function (e) {
      var malos = revisar();
      if (malos.length) {
        e.preventDefault();
        resumen.hidden = false;
        var b = resumen.querySelector("b"); if (b) b.textContent = malos.length;
        resumen.focus();
        return;
      }
      resumen.hidden = true;
    });
    // Si el servidor devolvió el estado enviado o con errores, el foco va ahí.
    if (enviado && !enviado.hidden) enviado.focus();
    else if (!resumen.hidden) resumen.focus();
  });

  var y = document.getElementById("y");
  if (y) y.textContent = new Date().getFullYear();
})();

// Book fijo en escritorio: aparece cuando el header sale de pantalla
(function(){var b=document.querySelector(".book"),h=document.querySelector("header");
if(!b||!h||!("IntersectionObserver" in window)){if(b)b.classList.add("ver");return}
new IntersectionObserver(function(e){b.classList.toggle("ver",!e[0].isIntersecting)}).observe(h)})();
