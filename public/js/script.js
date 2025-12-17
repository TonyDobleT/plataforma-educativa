function buscarCursos() {
    const q = document.getElementById("busqueda").value;
    if (!q) return;

    fetch(`../api/buscar_cursos.php?q=${encodeURIComponent(q)}`)
        .then(res => res.json())
        .then(data => {
            const contenedor = document.getElementById("resultados");
            contenedor.innerHTML = "";

            if (!data.items) {
                contenedor.innerHTML = "<p>No se encontraron cursos</p>";
                return;
            }

            data.items.forEach(curso => {
                contenedor.innerHTML += `
                    <div class="card">
                        <h3>
                          <a href="${curso.link}" target="_blank">
                            ${curso.title}
                          </a>
                        </h3>
                        <p>${curso.snippet}</p>
                    </div>
                `;
            });
        });
}
