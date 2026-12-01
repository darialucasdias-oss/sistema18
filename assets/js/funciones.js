/* SISTEMA 18 · funciones.js — menú, avisos, confirmaciones y tablas avanzadas.
   Todo es mejora progresiva: si algo falla, las páginas siguen funcionando. */

// ---------------------------------------------------------------- Avisos (toast)
function toast(texto, tipo) {
    var cont = document.getElementById("toasts");

    if (!cont) {
        cont = document.createElement("div");
        cont.id = "toasts";
        document.body.appendChild(cont);
    }

    var t = document.createElement("div");
    t.className = "toast toast-" + (tipo || "ok");
    t.setAttribute("role", "status");
    t.textContent = texto;
    cont.appendChild(t);

    setTimeout(function () {
        t.classList.add("salir");
        setTimeout(function () { t.remove(); }, 300);
    }, 4500);
}

// ---------------------------------------------------------------- Confirmación (modal)
function confirmar(texto) {
    return new Promise(function (resolver) {
        var fondo = document.createElement("div");
        fondo.className = "modal-fondo";
        fondo.innerHTML = '<div class="modal" role="dialog" aria-modal="true"><h4>Confirmar acción</h4><p></p>' +
            '<div class="modal-botones"><button type="button" class="crud-boton crud-secundario" data-r="0">Cancelar</button>' +
            '<button type="button" class="crud-boton crud-eliminar" data-r="1">Eliminar</button></div></div>';
        fondo.querySelector("p").textContent = texto;

        function cerrar(valor) {
            document.removeEventListener("keydown", tecla);
            fondo.remove();
            resolver(valor);
        }

        function tecla(ev) {
            if (ev.key === "Escape") { cerrar(false); }
        }

        fondo.addEventListener("click", function (ev) {
            if (ev.target === fondo) { cerrar(false); }
            var r = ev.target.getAttribute && ev.target.getAttribute("data-r");
            if (r !== null && r !== undefined) { cerrar(r === "1"); }
        });

        document.addEventListener("keydown", tecla);
        document.body.appendChild(fondo);
        fondo.querySelector('[data-r="0"]').focus();
    });
}

function iniciarConfirmaciones() {
    // Se quita el confirm() nativo: lo reemplaza el modal (sin JS seguiría funcionando el nativo).
    document.querySelectorAll("form[data-confirmar]").forEach(function (f) { f.removeAttribute("onsubmit"); });

    document.addEventListener("submit", function (ev) {
        var form = ev.target;

        if (!(form instanceof HTMLFormElement) || !form.dataset.confirmar) { return; }

        if (form.dataset.ok === "1") {
            form.dataset.ok = "";
            return;
        }

        ev.preventDefault();
        ev.stopImmediatePropagation();

        confirmar(form.dataset.confirmar).then(function (si) {
            if (!si) { return; }
            form.dataset.ok = "1";

            if (typeof form.requestSubmit === "function") { form.requestSubmit(); } else { form.submit(); }
        });
    }, true);
}

// ---------------------------------------------------------------- Menú lateral
function iniciarMenu() {
    var body = document.body;
    var boton = document.getElementById("btnMenu");
    var fondo = document.getElementById("menuOverlay");
    var movil = function () { return window.matchMedia("(max-width: 600px)").matches; };

    try {
        if (localStorage.getItem("menuCompacto") === "1") { body.classList.add("menu-compacto"); }
    } catch (e) { /* sin almacenamiento: se ignora */ }

    if (boton) {
        boton.addEventListener("click", function () {
            if (movil()) {
                body.classList.toggle("menu-abierto");
                return;
            }

            body.classList.toggle("menu-compacto");

            try {
                localStorage.setItem("menuCompacto", body.classList.contains("menu-compacto") ? "1" : "0");
            } catch (e) { /* se ignora */ }
        });
    }

    if (fondo) {
        fondo.addEventListener("click", function () { body.classList.remove("menu-abierto"); });
    }

    document.addEventListener("keydown", function (ev) {
        if (ev.key === "Escape") { body.classList.remove("menu-abierto"); }
    });
}

// Los mensajes de éxito pasan a ser avisos flotantes (los errores se quedan a la vista).
function iniciarAvisos() {
    var ok = document.querySelector(".crud-mensaje");

    if (ok) {
        toast(ok.textContent.trim(), "ok");
        ok.remove();
    }
}

// ---------------------------------------------------------------- Tablas avanzadas
function comparar(a, b) {
    var num = /^-?[\d.,]+$/;

    if (num.test(a) && num.test(b)) {
        var x = parseFloat(a.replace(/,/g, ""));
        var y = parseFloat(b.replace(/,/g, ""));

        if (!isNaN(x) && !isNaN(y)) { return x - y; }
    }

    return a.localeCompare(b, "es", { numeric: true, sensitivity: "base" });
}

function celdaCsv(valor) {
    var v = String(valor);

    // Evita que Excel interprete el texto como fórmula.
    if (/^[=+\-@]/.test(v) && !/^-?[\d.,]+$/.test(v)) { v = "'" + v; }

    return '"' + v.replace(/"/g, '""') + '"';
}

function mejorarTabla(tabla) {
    var cuerpo = tabla.tBodies[0];
    var cabecera = tabla.tHead && tabla.tHead.rows[0];
    var contenedor = tabla.parentNode;

    if (!cuerpo || !cabecera || !contenedor || !contenedor.parentNode) { return; }

    var items = Array.prototype.filter.call(cuerpo.rows, function (f) { return f.cells.length > 1; })
        .map(function (f) {
            return {
                fila: f,
                celdas: Array.prototype.map.call(f.cells, function (c) { return c.textContent.trim(); })
            };
        });

    if (items.length === 0) { return; }

    var cols = Array.prototype.slice.call(cabecera.cells);
    var estado = { col: -1, asc: true, pagina: 1, tam: 10, texto: "" };

    var barra = document.createElement("div");
    barra.className = "tabla-herramientas";
    barra.innerHTML = '<input type="search" class="tabla-filtro" placeholder="Filtrar en esta tabla..." aria-label="Filtrar tabla">' +
        '<label class="tabla-tam">Filas <select><option>10</option><option>25</option><option>50</option><option>100</option></select></label>' +
        '<button type="button" class="crud-boton crud-secundario tabla-exportar">Exportar CSV</button>';

    var pie = document.createElement("div");
    pie.className = "tabla-pie";
    pie.innerHTML = '<span class="tabla-info"></span><div class="tabla-pager">' +
        '<button type="button" class="crud-boton crud-secundario" data-p="-1">‹ Anterior</button>' +
        '<span class="tabla-pagina"></span>' +
        '<button type="button" class="crud-boton crud-secundario" data-p="1">Siguiente ›</button></div>';

    contenedor.parentNode.insertBefore(barra, contenedor);
    contenedor.parentNode.insertBefore(pie, contenedor.nextSibling);

    var info = pie.querySelector(".tabla-info");
    var pager = pie.querySelector(".tabla-pager");
    var etiqueta = pie.querySelector(".tabla-pagina");
    var anterior = pie.querySelector('[data-p="-1"]');
    var siguiente = pie.querySelector('[data-p="1"]');

    function filtrada() {
        var t = estado.texto.toLowerCase();
        var lista = items.filter(function (it) {
            return t === "" || it.celdas.join(" ").toLowerCase().indexOf(t) !== -1;
        });

        if (estado.col >= 0) {
            lista.sort(function (a, b) {
                var r = comparar(a.celdas[estado.col] || "", b.celdas[estado.col] || "");
                return estado.asc ? r : -r;
            });
        }

        return lista;
    }

    function pintar() {
        var lista = filtrada();
        var paginas = Math.max(1, Math.ceil(lista.length / estado.tam));

        if (estado.pagina > paginas) { estado.pagina = paginas; }

        var ini = (estado.pagina - 1) * estado.tam;
        var visibles = lista.slice(ini, ini + estado.tam);

        items.forEach(function (it) { it.fila.hidden = true; });
        visibles.forEach(function (it) {
            it.fila.hidden = false;
            cuerpo.appendChild(it.fila);
        });

        cols.forEach(function (th, i) {
            if (i === estado.col) {
                th.setAttribute("data-dir", estado.asc ? "asc" : "desc");
                th.setAttribute("aria-sort", estado.asc ? "ascending" : "descending");
            } else {
                th.removeAttribute("data-dir");
                th.removeAttribute("aria-sort");
            }
        });

        info.textContent = lista.length === 0
            ? "Sin resultados"
            : "Mostrando " + (ini + 1) + "–" + (ini + visibles.length) + " de " + lista.length +
              (lista.length !== items.length ? " (filtrado de " + items.length + ")" : "");
        etiqueta.textContent = "Página " + estado.pagina + " de " + paginas;
        anterior.disabled = estado.pagina <= 1;
        siguiente.disabled = estado.pagina >= paginas;
        pager.style.display = paginas <= 1 ? "none" : "";
    }

    cols.forEach(function (th, i) {
        if (th.classList.contains("no-orden")) { return; }

        var alternar = function () {
            if (estado.col === i) { estado.asc = !estado.asc; } else { estado.col = i; estado.asc = true; }
            estado.pagina = 1;
            pintar();
        };

        th.classList.add("ordenable");
        th.tabIndex = 0;
        th.addEventListener("click", alternar);
        th.addEventListener("keydown", function (ev) {
            if (ev.key === "Enter" || ev.key === " ") {
                ev.preventDefault();
                alternar();
            }
        });
    });

    barra.querySelector(".tabla-filtro").addEventListener("input", function (ev) {
        estado.texto = ev.target.value.trim();
        estado.pagina = 1;
        pintar();
    });

    barra.querySelector("select").addEventListener("change", function (ev) {
        estado.tam = parseInt(ev.target.value, 10) || 10;
        estado.pagina = 1;
        pintar();
    });

    pie.addEventListener("click", function (ev) {
        var p = ev.target.getAttribute && ev.target.getAttribute("data-p");

        if (p) {
            estado.pagina += parseInt(p, 10);
            pintar();
        }
    });

    barra.querySelector(".tabla-exportar").addEventListener("click", function () {
        var lista = filtrada();
        var indices = [];

        cols.forEach(function (th, i) { if (!th.classList.contains("no-orden")) { indices.push(i); } });

        var lineas = [indices.map(function (i) { return celdaCsv(cols[i].textContent.trim()); }).join(",")];

        lista.forEach(function (it) {
            lineas.push(indices.map(function (i) { return celdaCsv(it.celdas[i] || ""); }).join(","));
        });

        var blob = new Blob(["\ufeff" + lineas.join("\r\n")], { type: "text/csv;charset=utf-8" });
        var url = URL.createObjectURL(blob);
        var a = document.createElement("a");

        a.href = url;
        a.download = (tabla.getAttribute("data-export") || "tabla") + ".csv";
        document.body.appendChild(a);
        a.click();
        a.remove();
        setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
        toast("Archivo CSV generado (" + lista.length + " filas).", "ok");
    });

    pintar();
}

// ---------------------------------------------------------------- Arranque
document.addEventListener("DOMContentLoaded", function () {
    // Iconos Lucide
    if (window.lucide) {
        window.lucide.createIcons();
    }

    iniciarMenu();
    iniciarAvisos();
    iniciarConfirmaciones();
    document.querySelectorAll("table.crud-tabla").forEach(mejorarTabla);

    // Evita dobles envíos (respeta los formularios cuya confirmación se canceló)
    document.querySelectorAll("form").forEach(function (formulario) {
        formulario.addEventListener("submit", function (evento) {
            if (evento.defaultPrevented) {
                return;
            }

            const boton = formulario.querySelector("button[type='submit']");

            if (boton) {
                // Se difiere para no perder el envío del formulario
                setTimeout(function () {
                    boton.disabled = true;
                    boton.textContent = "Procesando...";
                }, 0);
            }
        });
    });

    // Buscador de módulos
    const buscador = document.getElementById("buscarModulo");
    const tarjetas = document.querySelectorAll("#listaModulos .tarjeta");
    const vacio = document.getElementById("sinResultados");

    if (buscador) {
        buscador.addEventListener("input", function () {
            const texto = buscador.value.trim().toLowerCase();
            let visibles = 0;

            tarjetas.forEach(function (tarjeta) {
                const coincide = (tarjeta.dataset.nombre || "").includes(texto);
                tarjeta.style.display = coincide ? "" : "none";
                if (coincide) { visibles++; }
            });

            if (vacio) {
                vacio.style.display = visibles === 0 ? "block" : "none";
            }
        });
    }
});
