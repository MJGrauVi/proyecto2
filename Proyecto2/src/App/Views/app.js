function insertar() {
    const libro = {
        titulo: document.getElementById("titulo").value,
        autor: document.getElementById("autor").value,
        precio: parseFloat(document.getElementById("precio").value)
    };

    fetch("../api/insertarLibro.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(libro)
    })
        .then(r => r.json())
        .then(data => mostrar(data));
}

function listar() {
    fetch("../api/verLibros.php")
        .then(r => r.json())
        .then(data => mostrar(data));
}

function modificar() {
    const datos = {
        titulo: document.getElementById("tituloMod").value,
        precio: parseFloat(document.getElementById("precioMod").value)
    };

    fetch("../api/modificarLibro.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(datos)
    })
        .then(r => r.json())
        .then(data => mostrar(data));
}

function mostrar(data) {
    document.getElementById("resultado").textContent =
        JSON.stringify(data, null, 2);
}
