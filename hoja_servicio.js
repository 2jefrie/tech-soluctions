const selectTrabajo = document.getElementById("SelectTrabajo");

const total = document.getElementById("TxtTotal");

selectTrabajo.addEventListener("change", function(){

    const opcionSeleccionada = selectTrabajo.options[
        selectTrabajo.selectedIndex
    ];

    const precio = opcionSeleccionada.getAttribute("data-precio");

    total.value = precio;

});


const selectCliente = document.getElementById("SelecCliente");

const nombre = document.getElementById("TxtNombre");

const apellido = document.getElementById("TxtApellido");

const telefono = document.getElementById("TxtTelefono");

const auxiliar = document.getElementById("TxtAuxiliar");

const correo = document.getElementById("TxtCorreo");


selectCliente.addEventListener("change", function(){

    const clienteSeleccionado = selectCliente.options[
        selectCliente.selectedIndex
    ];

    if(selectCliente.value == ""){

        nombre.value = "";
        apellido.value = "";
        telefono.value = "";
        auxiliar.value = "";
        correo.value = "";

    }else{

        nombre.value = clienteSeleccionado.getAttribute("data-nombre");

        apellido.value = clienteSeleccionado.getAttribute("data-apellido");

        telefono.value = clienteSeleccionado.getAttribute("data-telefono");

        auxiliar.value = clienteSeleccionado.getAttribute("data-auxiliar");

        correo.value = clienteSeleccionado.getAttribute("data-correo");

    }

});