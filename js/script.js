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

document.querySelectorAll(".borrar").forEach((tarea)=>{
    tarea.addEventListener("click",function(){
        tarea.parentElement.parentElement.remove();
    })
})



function crear(){
    console.log("hola:)")

}
function borrar() {
    console.log("Adiós:(")
    

}

nueva.addEventListener("click",crear)
