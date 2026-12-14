/*
  En este ejercicio NO se puede usar la propiedad style: el aspecto se cambia solo con clases.

  a) Añade la clase "caro" a las filas cuyo precio sea mayor que 100.
  b) Añade o quita la clase "agotado" según el stock sea 0 o no,
     usando classList.toggle(clase, condicion).
  c) Muestra en el párrafo #resumen cuántos productos son caros.
*/

let tabla=document.getElementsByTagName("tbody");

let filas = tabla[0].querySelectorAll("tr");

for(let i=0; i<filas.length; i++){
  
    let precio = Number(filas[i].cells[1].textContent);
    let stock  = Number(filas[i].cells[2].textContent);

    filas[i].classList.toggle("caro", precio > 100);
    filas[i].classList.toggle("agotado", stock == 0);

}

let resumen=document.getElementById("resumen");

let caros= document.getElementsByClassName("caro");

resumen.textContent= `${caros.length} son caros`;
