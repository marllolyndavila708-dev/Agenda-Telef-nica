<html>
<head>
<title>login</title>
<meta charset="UTF-8">
<link rel="icon" type="image/x-icon" href="img/logo.jpg">
<meta name="riewport" content="width= device-witch">
<title>AGENDA</title>
<center>
<style>
body {
    background: linear-gradient(135deg, #eeeeee, #d6d6d6);
    min-height: 100vh;
}
container {
    background-color: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.15);
}
* {
    box-sizing: border-box;
}
body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    background: linear-gradient(135deg, #f8eee5, #e6f1ee);
    color: #333;
}
header {
    background: #14453d;
    color: white;
    text-align: center;
    padding: 25px;
    font-size: 28px;
    font-weight: bold;
    box-shadow: 0 3px 10px rgba(0,0,0,.15);
}
.wrap {
    width: 95%;
    max-width: 1050px;
    margin: auto;
    padding: 30px 15px;
}
.panel {
    background: rgba(255,255,255,.97);
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,.12);
    padding: 25px;
    margin-bottom: 30px;
}
.form-panel {
    max-width: 550px;
    margin-left: auto;
    margin-right: auto;
    border-top: 6px solid #e0793c;
}
h2 {
    text-align: center;
    margin-top: 0;
    margin-bottom: 25px;
}
.form-panel h2 {
    color: #e0793c;
}
label {
    display: block;
    margin-top: 14px;
    margin-bottom: 6px;
    font-weight: bold;
    color: #555;
}
input[type="text"],
select {
    width: 100%;
    padding: 12px;
    border: 2px solid #c9ddd6;
    border-radius: 8px;
    font-size: 15px;
    background: #fff;
    transition: .2s;
}
input[type="text"]:focus,
select:focus {
    outline: none;
    border-color: #e0793c;
    box-shadow: 0 0 5px rgba(224,121,60,.25);
}
button.main {
    width: 100%;
    margin-top: 22px;
    padding: 13px;
    background: #e0793c;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: .2s;
}

button.main:hover {
    background: #c8632a;
    transform: translateY(-1px);
}
.list-panel {
    border-top: 6px solid #14453d;
}
.list-panel h2 {
    color: #14453d;
}
.search-row {
    display: flex;
    gap: 10px;
    margin-bottom: 20px;
}
.search-row input {
    flex: 1;
}
.search-row button {
    background: #14453d;
    color: white;
    border: none;
    padding: 0 22px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
}
.search-row button:hover {
    background: #0d332c;
}
.table-container {
    overflow-x: auto;
}
table {
    width: 100%;
    border-collapse: collapse;
    min-width: 700px;
}
thead {
    background: #14453d;
    color: white;
}
th,
td {
    padding: 13px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

tbody tr:nth-child(even) {
    background: #fbf0e4;
}

tbody tr:hover {
    background: #fde3cc;
}
.rol {
    display: block;
    margin-top: 4px;
    font-size: 12px;
    color: #777;
}
.icon {
    border: none;
    background: transparent;
    cursor: pointer;
    font-size: 18px;
    margin: 0 4px;
    padding: 5px;
}

.icon:hover {
    transform: scale(1.2);
}
.empty {
    text-align: center;
    color: #999;
    padding: 25px;
}
.modal {
    display: none;
    position: fixed;
    z-index: 10;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,.45);
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.modal-content {
    background: white;
    width: 100%;
    max-width: 500px;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 10px 30px rgba(0,0,0,.3);
}
.modal-content h2 {
    color: #14453d;
}
.modal-buttons {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}
.modal-buttons button {
    flex: 1;
    padding: 11px;
    border: none;
    border-radius: 7px;
    cursor: pointer;
    font-weight: bold;
}
.btn-guardar {
    background: #14453d;
    color: white;
}
.btn-cancelar {
    background: #ddd;
    color: #333;
}
@media(max-width: 600px) {
    header {
        font-size: 22px;
    }
    .panel {
        padding: 18px;
    }
    .search-row {
        flex-direction: column;
    }
    .search-row button {
        padding: 12px;
    }
}
</style>
</head>
<body>
<header>
     AGENDA CONTACTOS
</header>
<div class="wrap">
<div class="panel form-panel">
    <h2>Agregar Contacto</h2>
    <label for="nombre">Nombre</label>
    <input
        type="text"
        id="nombre"
        placeholder="Nombre"
    >
    <label for="apellido">Apellido</label>
    <input
        type="text"
        id="apellido"
        placeholder="Apellido"
    >
    <label for="telefono">Número de teléfono</label>
    <input
        type="text"
        id="telefono"
        placeholder="5555-5555"
    >
    <label for="pais">País</label>

    <select id="pais">
        <option value="Guatemala">Guatemala</option>
        <option value="México">México</option>
        <option value="Argentina">Argentina</option>
        <option value="Honduras">Honduras</option>
        <option value="EEUU">EEUU</option>
        <option value="El Salvador">El Salvador</option>
    </select>
    <label for="oficio">Oficio</label>
    <input
        type="text"
        id="oficio"
        placeholder="Docente,Amigo"
    >

    <button
        class="main"
        onclick="guardarContacto()"
    >
         Guardar Contacto
    </button>
</div>
<div class="panel list-panel">
    <h2>Lista de Contactos</h2>
    <div class="search-row">
        <input
            type="text"
            id="buscador"
            placeholder="Buscar contacto por nombre o apellido..."
            oninput="cargarContactos()"
        >
        <button onclick="cargarContactos()">
            🔎 Buscar
        </button>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Contacto</th>
                    <th>Teléfono</th>
                    <th>Opciones</th>
                </tr>
            </thead>
            <tbody id="tabla">
                <tr>
                    <td colspan="4" class="empty">
                        Cargando contactos...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
</div>
<div class="modal" id="modalEditar">
    <div class="modal-content">
        <h2>✏️ Editar Contacto</h2>
        <input type="hidden" id="editarId">
        <label>Nombre</label>
        <input
            type="text"
            id="editarNombre"
        >
        <label>Apellido</label>
        <input
            type="text"
            id="editarApellido"
        >
        <label>Número de teléfono</label>
        <input
            type="text"
            id="editarTelefono"
        >
        <label>País</label>
        <select id="editarPais">
            <option value="Guatemala">Guatemala</option>
            <option value="México">México</option>
            <option value="Argentina">Argentina</option>
            <option value="Honduras">Honduras</option>
            <option value="EEUU">EEUU</option>
            <option value="El Salvador">El Salvador</option>
        </select>
        <label>Oficio</label>
        <input
            type="text"
            id="editarOficio"
        >
        <div class="modal-buttons">
            <button
                class="btn-cancelar"
                onclick="cerrarModal()"
            >
                Cancelar
            </button>
            <button
                class="btn-guardar"
                onclick="guardarEdicion()"
            >
                Guardar cambios
            </button>
        </div>
    </div>
</div>
<script>
function guardarContacto() {
    const nombre = document.getElementById("nombre").value.trim();
    const apellido = document.getElementById("apellido").value.trim();
    const telefono = document.getElementById("telefono").value.trim();
    const pais = document.getElementById("pais").value;
    const oficio = document.getElementById("oficio").value.trim();
    if (
        nombre === "" 
        apellido === "" 
        telefono === "" 
        oficio === ""
    ) {
        alert("Por favor, completa todos los campos.");
        return;
    }
    const datos = new FormData();
    datos.append("accion", "guardar");
    datos.append("nombre", nombre);
    datos.append("apellido", apellido);
    datos.append("telefono", telefono);
    datos.append("pais", pais);
    datos.append("oficio", oficio);
    fetch("contactos.php", {
        method: "POST",
        body: datos
    })
    .then(respuesta => respuesta.text())
    .then(resultado => {
        if (resultado.trim() === "ok") {

            alert("✅ Contacto guardado correctamente.");
            limpiarFormulario();
            cargarContactos();
        } else {
            alert("❌ No se pudo guardar el contacto.");
        }

    })
    .catch(error => {
        console.error(error);
        alert("❌ Error al conectar con el servidor.");

    });

}
function limpiarFormulario() {
    document.getElementById("nombre").value = "";
    document.getElementById("apellido").value = "";
    document.getElementById("telefono").value = "";
    document.getElementById("oficio").value = "";
    document.getElementById("pais").selectedIndex = 0;
}

function cargarContactos() {
    const buscar = document.getElementById("buscador").value;
    fetch(
        "contactos.php?accion=listar&buscar="
        + encodeURIComponent(buscar)
    )
    .then(respuesta => respuesta.json())
    .then(contactos => {
        const tabla = document.getElementById("tabla");
        tabla.innerHTML = "";
        if (contactos.length === 0) {
            tabla.innerHTML = `
                <tr>
                    <td colspan="4" class="empty">
                        No hay contactos registrados.
                    </td>
                </tr>
            `;
            return;
        }
        contactos.forEach((contacto, indice) => {
            tabla.innerHTML += `
                <tr>
                    <td>
                        ${indice + 1}
                    </td>
                    <td>
                        <strong>
                            ${escapeHTML(contacto.Nombre)}
                            ${escapeHTML(contacto.Apellido)}
                        </strong>
                        <span class="rol">
                            ${escapeHTML(contacto.Pais)}
                            ·
                            ${escapeHTML(contacto.Oficio)}
                        </span>
                    </td>
                    <td>
                        ${escapeHTML(contacto.Telefono)}
                    </td>
                    <td>
                        <button
                            class="icon"
                            title="Editar"
                            onclick='abrirEditar(${JSON.stringify(contacto)})'
                        >
                            ✏️
                        </button>
                        <button
                            class="icon"
                            title="Eliminar"
                            onclick="eliminarContacto(${contacto.id})"
                        >
                            🗑️
                        </button>
                    </td>
                </tr>
            `;
        });
    })
    .catch(error => {
        console.error(error);
        document.getElementById("tabla").innerHTML = `
            <tr>
                <td colspan="4" class="empty">
                    ❌ No se pudo conectar con la base de datos.

                </td>
            </tr>
        `;
    });

}
function abrirEditar(contacto) {
    document.getElementById("editarId").value = contacto.id;
    document.getElementById("editarNombre").value = contacto.Nombre;
    document.getElementById("editarApellido").value = contacto.Apellido;
    document.getElementById("editarTelefono").value = contacto.Telefono;
    document.getElementById("editarPais").value = contacto.Pais;
    document.getElementById("editarOficio").value = contacto.Oficio;
    document.getElementById("modalEditar").style.display = "flex";
}
function cerrarModal() {

    document.getElementById("modalEditar").style.display = "none";
}
function guardarEdicion() {
    const id = document.getElementById("editarId").value;
    const nombre = document.getElementById("editarNombre").value.trim();
    const apellido = document.getElementById("editarApellido").value.trim();
    const telefono = document.getElementById("editarTelefono").value.trim();
    const pais = document.getElementById("editarPais").value;
    const oficio = document.getElementById("editarOficio").value.trim();
    if (
        nombre === "" 
        apellido === "" 
        telefono === "" 
        oficio === ""
    ) {
        alert("Por favor, completa todos los campos.");
        return;
    }
    const datos = new FormData();
    datos.append("accion", "editar");
    datos.append("id", id);
    datos.append("nombre", nombre);
    datos.append("apellido", apellido);
    datos.append("telefono", telefono);
    datos.append("pais", pais);
    datos.append("oficio", oficio);
    fetch("contactos.php", {
        method: "POST",
        body: datos
    })
    .then(respuesta => respuesta.text())
    .then(resultado => {
        if (resultado.trim() === "ok") {
            alert("✅ Contacto actualizado correctamente.");
            cerrarModal();
            cargarContactos();
        } else {
            alert("❌ No se pudo actualizar el contacto.");
        }
    })
    .catch(error => {
        console.error(error);
        alert("❌ Error al actualizar.");

    });

}

function eliminarContacto(id) {
    const confirmar = confirm(
        "¿Estás segura de que deseas eliminar este contacto?"
    );
    if (!confirmar) {
        return;
    }
    const datos = new FormData();
    datos.append("accion", "eliminar");
    datos.append("id", id);
    fetch("contactos.php", {
        method: "POST",
        body: datos
    })
    .then(respuesta => respuesta.text())
    .then(resultado => {
        if (resultado.trim() === "ok") {
            alert("🗑️ Contacto eliminado correctamente.");
            cargarContactos();
        } else {
            alert("❌ No se pudo eliminar el contacto.");
        }
    })
    .catch(error => {
        console.error(error);
        alert("❌ Error al eliminar.");

    });

}

function escapeHTML(texto) {
    const div = document.createElement("div");
    div.textContent = texto ?? "";
    return div.innerHTML;

}
cargarContactos();
</script>
</body>
</html>