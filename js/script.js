document.querySelectorAll(".columna").forEach((columna)=>{
    new Sortable(columna, {
        group: "todo",
        // animation: 150,
        // draggable: "tarjeta",
        onEnd: () => {
            const final=[];
            document.querySelectorAll(".columna").forEach((lista)=>{
                const estado = lista.dataset.estado;
                lista.querySelectorAll(".tarjeta").forEach((elemento, indice)=>{
                    final.push({
                        id: elemento.dataset.id,
                        estado: estado,
                        posicion: indice
                    });
                });
            });
            console.log("Post-orden:", final);
        }
    });
});

let nueva = document.querySelector(".creatarea");
//Borrar solo botón de borrado
let tareas_borrar=document.querySelectorAll(".borrar")
tareas_borrar.forEach((tarea)=>{
    tarea.addEventListener("click",function(){
        tarea.parentElement.parentElement.remove();
    })
})

function crear(){
    // document.querySelector(".columna-idea").innerHTML =
    //                 "<div class='card' draggable='true' data-id='2'>"+
    //                     "<h5 class='card-header'>Título 2</h5>"+
    //                     "<div class='card-body'>"+
    //                         "<p class='card-text'>Esta tarea está tareando como debería tarear</p>"+
    //                         "<a href='#' class='btn btn-danger borrar'>Borrar</a>"+
    //                     "</div>"+
    //                 "</div>"
    let carta=document.createElement('div');
    let titulo=document.createElement('input');
    let cuerpo=document.createElement('div');
    let contenido=document.createElement('textarea');
    let borrabtn=document.createElement('a')
    //ajustes título
    titulo.placeholder="Título tarea"
    titulo.classList.add('card-header')
    //ajustes cuerpo
    cuerpo.classList.add('card-body')
    //ajustes contenido
    contenido.placeholder="Descripción tarea"
    //ajustes botón
    borrabtn.href="#"
    borrabtn.classList.add('btn','btn-danger', 'borrar')
    borrabtn.textContent="Borrar"
    //ajustes card
    carta.classList.add('card')

    //incorporar elementos
    cuerpo.append(borrabtn)
    cuerpo.append(contenido)

    carta.append(titulo)
    carta.append(cuerpo)

    document.querySelector(".columna-idea").append(carta)
    tareas_borrar=document.querySelectorAll(".borrar")
    console.log("hola:)")

}
function borrar() {
    console.log("Adiós:(")
    

}

nueva.addEventListener("click",crear)
