const tareas = document.getElementById('tareas');
import Sortable from 'sortablejs/modular/sortable.core.esm.js';
// Simple list
Sortable.create(tareas, { /* options */ });



new Sortable(tareas, {
    animation: 150,
    ghostClass: 'blue-background-class'
});

