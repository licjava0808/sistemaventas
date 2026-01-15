var tabla;


function init(){

    mostrarelformulario(false);
    listar();


}



function limpiar(){
    $("#nombre").val("");
    $("#descripcion").val("");
    $("#idcategoria").val("");
}

function mostrarelformulario(x){

    limpiar();

    if(x){
        $("#listadoderegistros").hide();
        $("#formularioregistros").show();
        $("#btnGuardar").prop("disabled".false);
        $("#btnagregar").hide();

    }else{
        $("#listadoderegistros").show();
        $("#formularioregistros").hide();
        $("#btnagregar").show();
    }

}

function cancelarformulario(){

    limpiar();
    mostrarelformulario(false);

}

function listar(){

}
tabla = $('#tablalistado').dataTable(
    
    {
        "aProccessing": true,//Activamos el procesamiento del datatable
        "aServerSide": true,//Paginación y filtrado realizados por el servidor
        dom: 'Bfrtip',//Definimos los elementos del control de tabla

            buttons: [
                'copyHtml5',
                'excelHtml5',
                'csvHtml5',
                'pdf'
            ],


            "ajax":
            {
                url: '../ajax/categoria.php?op=listar',
                type : "get",
                dataType : "json",
                error: function(e){
                    console.log(e.responseText);
                }
            },

        "bDestroy": true,
        "iDisplayLength": 5,//Paginación
        "order": [[ 0, "desc" ]]//Ordenar (columna,ordena)
}).DataTable();


init();