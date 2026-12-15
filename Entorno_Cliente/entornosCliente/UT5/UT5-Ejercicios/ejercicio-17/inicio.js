const DATOS_FORMULARIO =
  '{"campos": [{"label": "Código ciclo","id": "codCiclo","name": "codCiclo","obligatorio": true}, {"label": "Descripción ciclo","id": "desCiclo","name": "desCiclo","obligatorio": true},{"label": "Observaciones","id": "observaciones","name": "observaciones","obligatorio": false}]}';

const OBJformulario = JSON.parse(DATOS_FORMULARIO);
const campos = OBJformulario.campos;

let botonFormulario=document.getElementById("validar");



for(let i=0; i<campos.length; i++){

  let p=document.createElement("p");
  let label=document.createElement("label");
  let input=document.createElement("input");

  label.textContent=campos[i].label;
  label.setAttribute("for", campos[i].id);
  p.append(label);
  botonFormulario.before(p);

  input.setAttribute("id", campos[i].id);
  input.setAttribute("name", campos[i].name);
  if(campos[i].obligatorio == true){
      input.setAttribute("required", "true");
  }
  p.append(input);
  //botonFormulario.before(p);

}