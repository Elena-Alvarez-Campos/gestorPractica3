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
let guardado_boton = document.querySelector(".guardabtn")
let nuevotablon = document.querySelector(".creatablon");
//Borrar solo botón de borrado

function crearcarta(){
    // document.querySelector(".columna-idea").innerHTML =
    //                 "<div class='card' draggable='true' data-id='2'>"+
    //                     "<h5 class='card-header'>Título 2</h5>"+
    //                     "<div class='card-body'>"+
    //                         "<p class='card-text'>Esta tarea está tareando como debería tarear</p>"+
    //                         "<a href='#' class='btn btn-danger borrar'>Borrar</a>"+
    //                     "</div>"+
    //                 "</div>"
    //coger otros elementos
    let titulo_content=document.querySelector(".nuevotit").value
    document.querySelector(".nuevotit").value="";
    let desc_content=document.querySelector(".nuevadesc").value
    document.querySelector(".nuevadesc").value="";
    console.log(titulo_content)
    console.log(desc_content)
    //Creación elementos
    let carta=document.createElement('div');
    let titulo=document.createElement('input');
    let cuerpo=document.createElement('div');
    let contenido=document.createElement('textarea');
    let borrabtn=document.createElement('a')
    let conjunto_casilla=document.createElement('div')
    let checkbox=document.createElement('input')
    let inputcheckbox=document.createElement('lable')
    //ajustes título
    titulo.placeholder="Título tarea"
    titulo.classList.add('card-header')
    titulo.value=titulo_content
    //ajustes cuerpo
    cuerpo.classList.add('card-body')
    //ajustes contenido
    contenido.placeholder="Descripción tarea"
    contenido.value=desc_content
    //ajustes botón
    borrabtn.href="#"
    borrabtn.classList.add('btn','btn-danger', 'borrar')
    borrabtn.textContent="Borrar"
    //ajustes card
    carta.classList.add('card')
    //ajustes checkbox
    checkbox.type="checkbox"
    //ajustes input de checkbox
    inputcheckbox.textContent="prueba"
    //ajustes grupo checkbox


    //incorporar elementos
    cuerpo.append(contenido)
    cuerpo.append(checkbox)
    cuerpo.append(inputcheckbox)
    cuerpo.append(borrabtn)



    carta.append(titulo)
    carta.append(cuerpo)

    document.querySelector(".columna-idea").append(carta)
    let tareas_borrar=document.querySelectorAll(".borrar")
    tareas_borrar.forEach((tarea)=>{
        tarea.addEventListener("click",function(){
            tarea.parentElement.parentElement.remove();
        })
    })

    console.log("hola:)")

}
function crearblero(){
    console.log("Creando un tablero, ya ya")
}

function borrar() {
    console.log("Adiós:(")
    

}
function guardar() {
    alert("Cambios guardados")
}

nueva.addEventListener("click",crearcarta);
guardado_boton.addEventListener("click",guardar);
nuevotablon.addEventListener("click",crearblero);