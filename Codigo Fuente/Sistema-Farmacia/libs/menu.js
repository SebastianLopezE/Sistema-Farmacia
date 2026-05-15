$(document).ready(function(){
    $.ajax({
        url: '../php/Form/validarExistencia.php?opcion=1',
        type: 'post',
        dataType: 'json',
        success: function(resultado) {
            if(resultado){
                for (let i = 0; i < resultado.length; i++) {
                    // descripcion = resultado[i].descripcion;
                    productosSinExistencia = resultado.filter(producto => producto.cantidad >= 0 && producto.cantidad <= 3 );
                    if (productosSinExistencia.length > 0) {
                        mostrarAlerta(`Quedan pocos productos: ${productosSinExistencia.map(producto => producto.descripcion).join(', ')}`);
                    }
                }
            }
        }
    });
});

function mostrarAlerta(mensaje) {
    alertaElemento = document.getElementById('alerta');
    alertaElemento.textContent = mensaje;
    alertaElemento.style.color = 'red';
    alertaElemento.style.fontSize = '16px';
    setTimeout(() => {
      alertaElemento.style.display = 'none';
    }, 3000);
}