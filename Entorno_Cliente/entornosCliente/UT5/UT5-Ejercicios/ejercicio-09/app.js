const productos = [
  { id: 1, nombre: "Manzana", categoria: "fruta" },
  { id: 2, nombre: "Lechuga", categoria: "verdura" },
  { id: 3, nombre: "Plátano", categoria: "fruta" },
  { id: 4, nombre: "Zanahoria", categoria: "verdura" },
  { id: 5, nombre: "Queso", categoria: "lácteo" },
  { id: 6, nombre: "Naranja", categoria: "fruta" },
];

/*
  a) Crea una tarjeta por cada producto dentro del div#tarjetas:
       <div class="tarjeta" data-id="..." data-categoria="...">nombre</div>
     Usa dataset para crear los atributos data-*.

  b) Escribe la función mostrarCategoria(categoria), que deja visibles solo
     las tarjetas de esa categoría (lee dataset.categoria y usa la propiedad hidden).

  c) Pruébala en la consola: mostrarCategoria("fruta");
*/

// a) Guardaremos el id y la categoría de cada producto en su tarjeta.
const contenedor = document.getElementById("tarjetas");

for (const producto of productos) {
  const tarjeta = document.createElement("div");
  tarjeta.classList.add("tarjeta");
  tarjeta.dataset.id = producto.id;
  tarjeta.dataset.categoria = producto.categoria;
  tarjeta.textContent = producto.nombre;
  contenedor.append(tarjeta);
}

// b) Ocultaremos cada tarjeta cuya categoría sea distinta de la elegida.
function mostrarCategoria(categoria) {
  const tarjetas = contenedor.querySelectorAll(".tarjeta");
  for (const tarjeta of tarjetas) {
    tarjeta.hidden = tarjeta.dataset.categoria !== categoria;
  }
}

// c) Veremos Manzana, Plátano y Naranja. Desde la consola podremos cambiar la categoría.
mostrarCategoria("fruta");
