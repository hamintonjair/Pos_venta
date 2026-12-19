let cod_productoV;
let Pagar = 0;

// Función para obtener la URL base dinámicamente
function getBaseURL() {
    // Intentar obtener desde el meta tag o usar fallback
    const metaUrl = document.querySelector('meta[name="base-url"]');
    if (metaUrl) {
        return metaUrl.getAttribute('content');
    }
    // Fallback para desarrollo local
    return '/';
}
//buscar por codigo
function buscarCodigoVenta(e) {
    e.preventDefault();

    if (e.which == 13) {
        const cod = document.getElementById("codigo2").value;
        cod_productoV = cod;
        let base_url = getBaseURL();

        const url = base_url + "Ventas/buscarVenta/" + cod;
        const http = new XMLHttpRequest();
        http.open("GET", url, true);
        http.send();
        http.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                const resp = JSON.parse(this.responseText);

                if (resp.post == "Producto agotado." || resp.post == "Producto no existe.") {

                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        title: resp.post,
                        showConfirmButton: false,
                        timer: 2200
                    })
                    $("#descripcion").val("Descripcion del producto");
                    $("#cantidad").val("0.00").prop('disabled', true).removeAttr('max');
                    $("#stock_disponible").addClass('d-none').text('');
                    $("#precio").val("0.00");
                    $("#sub_total").val("0.00");
                    $("#iva").val("0.00");
                    $("#precio").focus();

                } else {
                    const stockDisp = parseInt(resp[0].cantidad, 10) || 0;
                    $("#nombre").val("");
                    $("#descripcion").val(resp[0].descripcion);
                    $("#precio").val(resp[0].precio_venta);
                    $("#iva").val(resp[0].iva);
                    $("#id").val(resp[0].id);
                    $("#cantidad").removeAttr('disabled').attr('max', stockDisp);
                    $("#stock_disponible")
                        .removeClass('d-none badge-info badge-warning badge-danger')
                        .addClass(stockDisp <= 5 ? 'badge-warning' : 'badge-info')
                        .text('Stock: ' + stockDisp);
                    $("#cantidad").val("");
                    $("#cantidad").focus();

                }
            }
        }
    }

}
//buscar por nombre
function buscarNombre() {
    let base_url = getBaseURL();

    // const nomb = document.getElementById("nombre").value;
    const select = $("#nombre");
    const nomb = select.val();
    // const cod = nomb.replace(/ /g, '+');
    const cod = encodeURIComponent(nomb.replace(/ /g, '+'));

    cod_producto = cod;
    $.ajax({
        url: base_url + 'Ventas/buscarVenta/' + cod,
        type: "GET",
        dataType: "json",
        data: {
            cod: cod
        },
        success: function(resp) {
            if (resp.post == "Producto agotado." || resp.post == "Producto no existe.") {

                Swal.fire({
                    position: 'top-end',
                    icon: 'error',
                    title: resp.post,
                    showConfirmButton: false,
                    timer: 2200
                })
                $("#descripcion").val("Descripcion del producto");
                $("#cantidad").val("0.00").prop('disabled', true).removeAttr('max');
                $("#stock_disponible").addClass('d-none').text('');
                $("#precio").val("0.00");
                $("#sub_total").val("0.00");
                $("#iva").val("0.00");
                $("#precio").focus();

            } else {
                const stockDisp = parseInt(resp[0].cantidad, 10) || 0;
                $("#nombre").val("");
                $("#descripcion").val(resp[0].descripcion);
                $("#precio").val(resp[0].precio_venta);
                $("#iva").val(resp[0].iva);
                $("#id").val(resp[0].id);
                $("#cantidad").removeAttr('disabled').attr('max', stockDisp);
                $("#stock_disponible")
                    .removeClass('d-none badge-info badge-warning badge-danger')
                    .addClass(stockDisp <= 5 ? 'badge-warning' : 'badge-info')
                    .text('Stock: ' + stockDisp);
                $("#cantidad").val("");
                $("#cantidad").focus();

            }
        }
    });

}
//filtro
function filtrarProductos() {
    const input = document.getElementById("buscador");
    const filter = input.value.toUpperCase();
    const select = document.getElementById("nombre");
    const options = select.getElementsByTagName("option");

    for (let i = 0; i < options.length; i++) {
        const text = options[i].textContent || options[i].innerText;
        if (text.toUpperCase().indexOf(filter) > -1) {
            options[i].style.display = "";
        } else {
            options[i].style.display = "none";
        }
    }
}
let buscarClienteTimer = null;

function ejecutarBuscarCliente(mostrarAlerta) {
    let base_url = getBaseURL();
    const cedula = document.getElementById("cedula").value.trim();
    if (!cedula) {
        $("#cliente").val("");
        $("#ID").val("");
        return;
    }
    const url = base_url + "Ventas/buscarCliente/" + encodeURIComponent(cedula);
    const http = new XMLHttpRequest();
    http.open("GET", url, true);
    http.send();
    http.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            let resp;
            try {
                resp = JSON.parse(this.responseText);
            } catch (err) {
                window.location.href = base_url;
                return;
            }

            if (resp && resp.length > 0) {
                $("#cliente").val(resp[0].nombre);
                $("#ID").val(resp[0].id);
            } else {
                $("#cliente").val("");
                $("#ID").val("");
                if (mostrarAlerta) {
                    Swal.fire({
                        position: 'top-end',
                        icon: 'error',
                        title: 'El cliente no existe',
                        showConfirmButton: false,
                        timer: 2200
                    })
                }
            }
        }
    }
}

//buscar cliente automáticamente sin necesidad de Enter
function buscarCliente(e) {
    if (e && e.which == 13) e.preventDefault();
    if (buscarClienteTimer) {
        clearTimeout(buscarClienteTimer);
        buscarClienteTimer = null;
    }
    if (e && e.which == 13) {
        ejecutarBuscarCliente(true);
        return;
    }
    buscarClienteTimer = setTimeout(function() {
        ejecutarBuscarCliente(false);
    }, 550);
}

// Función para buscar cliente con botón
function buscarClienteBtn() {
    let base_url = getBaseURL();

    const cedula = document.getElementById("cedula").value;
    
    if (cedula == '') {
        Swal.fire({
            position: 'top-end',
            icon: 'warning',
            title: 'Ingrese una cédula',
            showConfirmButton: false,
            timer: 2200
        })
        return;
    }

    const url = base_url + "Ventas/buscarCliente/" + cedula;
    const http = new XMLHttpRequest();
    http.open("GET", url, true);
    http.send();
    http.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            const resp = JSON.parse(this.responseText);

            if (resp && resp.length > 0) {
                $("#cliente").val(resp[0].nombre);
                $("#ID").val(resp[0].id);
            } else {
                Swal.fire({
                    position: 'top-end',
                    icon: 'error',
                    title: 'El cliente no existe',
                    showConfirmButton: false,
                    timer: 2200
                })
                $("#cedula").val("");
                $("#cliente").val("");
                $("#ID").val("");
                $("#codigo2").focus();
            }
        }
    }
}

let totalPago;
let autoAddVentaTimer = null;
let enviandoProductoVenta = false;
//calcular cantidad y agregar automaticamente sin necesidad de Enter
function calcularPrecioVenta(e) {
    if (e) e.preventDefault();

    var cant = parseFloat($('#cantidad').val()) || 0;
    var precio = parseFloat($('#precio').val()) || 0;
    var iva = parseFloat($('#iva').val()) || 0;

    const subTotal = precio * cant;
    const subIva = (subTotal * iva) / 100;
    document.getElementById("sub_total").value = subIva + subTotal;

    if (autoAddVentaTimer) {
        clearTimeout(autoAddVentaTimer);
        autoAddVentaTimer = null;
    }

    if (e && e.which == 13) {
        if (cant > 0) agregarProducto();
        return;
    }

    if (cant > 0 && $('#id').val()) {
        autoAddVentaTimer = setTimeout(function() {
            agregarProducto();
        }, 650);
    }
}

// Función para agregar producto automáticamente al ingresar cantidad
function agregarProducto() {
    if (enviandoProductoVenta) return;
    let base_url = getBaseURL();
    let cant = parseFloat($('#cantidad').val());
    let idProd = $('#id').val();
    
    if (idProd && !isNaN(cant) && cant > 0) {
        enviandoProductoVenta = true;
        $("#precio").removeAttr('disabled');
        const url = base_url + "Ventas/ingresar";
        const frm = document.getElementById("frmVenta");
        const http = new XMLHttpRequest();
        http.open("POST", url, true);
        http.send(new FormData(frm));
        http.onreadystatechange = function() {
            if (this.readyState == 4) {
                enviandoProductoVenta = false;
                if (this.status == 200) {
                    let resp;
                    try {
                        resp = JSON.parse(this.responseText);
                    } catch (err) {
                        window.location.href = base_url;
                        return;
                    }

                    if (resp.modificado == true) {
                        Swal.fire({
                            position: 'top-end',
                            icon: 'success',
                            title: resp.post,
                            showConfirmButton: false,
                            timer: 1800
                        })
                        frm.reset();
                        $("#id").val("");
                        cargarDetalle();
                        $("#precio").prop('disabled', true);
                        $("#cantidad").prop('disabled', true).removeAttr('max');
                        $("#stock_disponible").addClass('d-none').text('');
                        $("#codigo2").focus();


                    } else if (resp.actualizado == true) {

                        Swal.fire({
                            position: 'top-end',
                            icon: 'success',
                            title: resp.post,
                            showConfirmButton: false,
                            timer: 1800
                        })
                        frm.reset();
                        $("#id").val("");
                        cargarDetalle();
                        $("#precio").prop('disabled', true);
                        $("#cantidad").prop('disabled', true).removeAttr('max');
                        $("#stock_disponible").addClass('d-none').text('');
                        $("#codigo2").focus();

                    } else {
                        Swal.fire({
                            position: 'top-end',
                            icon: 'error',
                            title: resp.post,
                            showConfirmButton: false,
                            timer: 2200
                        })
                        $("#precio").prop('disabled', true);
                        $("#cantidad").val("");
                    }
                }
            }
        }
    }
}
// Función para verificar si hay productos en el carrito al cargar la página
function verificarCarritoExistente() {
    let base_url = getBaseURL();
    
    $.ajax({
        url: base_url + "Ventas/listar",
        type: "GET",
        dataType: "json",
        success: function(resp) {
            if (resp.detalle && resp.detalle.length > 0) {
                cargarDetalle();
            }
        },
        error: function() {
            console.log("Error al verificar carrito existente");
        }
    });
}

//mostar detalles del producto de la compra

function cargarDetalle() {
    let base_url = getBaseURL();

    const url = base_url + "Ventas/listar";
    $.ajax({
        url: url,
        type: "GET",
        dataType: "json",
        success: function(resp) {
            let html = '';

            $.each(resp.detalle, function(index, row) {
                const precio = new Intl.NumberFormat().format(row.precio);
                const sub_total = new Intl.NumberFormat().format(row.sub_total);

                html += `<tr>
                    <td>${row.id}</td>
                    <td>${row.descripcion}</td>
                    <td>${row.cantidad}</td>
                    <td>
                        <input class="form-control" placeholder="Descuento" type="number" min="0" id="descuento_${row.id}" oninput="calcularDescuento(event, ${row.id})" onkeyup="calcularDescuento(event, ${row.id})">
                    </td>
                    <td>${row.descuento}</td>
                    <td>${precio}</td>
                    <td>${row.iva}</td>
                    <td>${sub_total}</td>     
                    <td>
                        <button class="btn btn-danger" title="Eliminar" type="button" onclick="deleteDetalle(${row.id})"><i class="fas fa-trash-alt"></i></button>
                    </td>            
                </tr>`;
            });

            Pagar = resp.total_pagar[0].total;
            const pagar = new Intl.NumberFormat().format(resp.total_pagar[0].total);
            $("#tblDetalle").html(html);
            $("#total").val(pagar);
            totalPago = pagar;
        },
        error: function() {
            alert("Error al cargar los detalles de venta.");
        }
    });
}

// Función para aplicar descuento con botón
function aplicarDescuento(id) {
    let base_url = getBaseURL();
    
    const descuento = document.getElementById(`descuento_${id}`).value;
    
    if (descuento == '') {
        Swal.fire({
            position: 'top-end',
            icon: 'error',
            title: 'Ingrese el descuento',
            showConfirmButton: false,
            timer: 2200
        })
        return;
    }

    const url = base_url + "Ventas/calcularDescuento/" + id + "/" + descuento;
    const http = new XMLHttpRequest();
    http.open("GET", url, true);
    http.send();
    http.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            const resp = JSON.parse(this.responseText);
            if (resp.modificado == true) {
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: resp.post,
                    showConfirmButton: false,
                    timer: 2200
                })
                cargarDetalle();
            } else {
                Swal.fire({
                    position: 'top-end',
                    icon: 'error',
                    title: resp.post,
                    showConfirmButton: false,
                    timer: 2200
                })
            }
        }
    }
}

let descuentoTimers = {};

function aplicarDescuentoAuto(id, descuento) {
    let base_url = getBaseURL();
    const url = base_url + "Ventas/calcularDescuento/" + id + "/" + encodeURIComponent(descuento);
    const http = new XMLHttpRequest();
    http.open("GET", url, true);
    http.send();
    http.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            let resp;
            try {
                resp = JSON.parse(this.responseText);
            } catch (err) {
                window.location.href = base_url;
                return;
            }
            if (resp.modificado == true) {
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: resp.post,
                    showConfirmButton: false,
                    timer: 1800
                })
                cargarDetalle();
            } else {
                Swal.fire({
                    position: 'top-end',
                    icon: 'error',
                    title: resp.post,
                    showConfirmButton: false,
                    timer: 2200
                })
            }
        }
    }
}

//calcular descuento automáticamente sin necesidad de Enter
function calcularDescuento(e, id) {
    if (e && e.which == 13) e.preventDefault();

    const descuento = (e.target.value || '').trim();
    if (descuentoTimers[id]) {
        clearTimeout(descuentoTimers[id]);
        delete descuentoTimers[id];
    }

    if (descuento === '' || isNaN(parseFloat(descuento)) || parseFloat(descuento) < 0) {
        return;
    }

    if (e && e.which == 13) {
        aplicarDescuentoAuto(id, descuento);
        return;
    }

    descuentoTimers[id] = setTimeout(function() {
        aplicarDescuentoAuto(id, descuento);
    }, 750);
}
//eliminar detalle
function deleteDetalle(id) {
    id_producto = id;
    let base_url = getBaseURL();

    const url = base_url + "Ventas/delete/" + id;
    const http = new XMLHttpRequest();
    http.open("GET", url, true);
    http.send();
    http.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            const resp = JSON.parse(this.responseText);
            if (resp.modificado == true) {
                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: resp.post,
                    showConfirmButton: false,
                    timer: 2200
                })
                cargarDetalle();
            } else {
                Swal.fire({
                    position: 'top-end',
                    icon: 'error',
                    title: resp.post,
                    showConfirmButton: false,
                    timer: 2200
                })
            }
        }
    }
}

let efectivos = 0;
let cambio = 0;

//pago efectivo
function efectivo(e) {
    // Permitir escribir números sin interrupción
    let valorEfectivo = document.getElementById("efectivos").value;
    
    // Solo calcular si hay un valor válido
    if (valorEfectivo !== "" && !isNaN(valorEfectivo)) {
        efectivos = parseFloat(valorEfectivo);
        cambio = efectivos - Pagar;
        
        // Formatear y mostrar el cambio
        if (cambio >= 0) {
            document.getElementById("devolver").value = new Intl.NumberFormat().format(cambio);
            document.getElementById("devolver").style.color = "#28a745"; // Verde para cambio positivo
        } else {
            document.getElementById("devolver").value = new Intl.NumberFormat().format(Math.abs(cambio));
            document.getElementById("devolver").style.color = "#dc3545"; // Rojo para falta dinero
        }
        
        // Guardar en sesión automáticamente (solo si el cambio es válido)
        let base_url = getBaseURL();
        const url = base_url + "Ventas/ingresarCambio";
        const frm = document.getElementById("frmCerrar");
        const http = new XMLHttpRequest();
        http.open("POST", url, true);
        http.send(new FormData(frm));
        http.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                const resp = JSON.parse(this.responseText);
                // No limpiar el campo si hay error, permitir continuar escribiendo
            }
        }
    } else if (valorEfectivo === "") {
        // Limpiar cambio si el campo está vacío
        document.getElementById("devolver").value = "";
        document.getElementById("devolver").style.color = "#000";
    }
    
    // Manejar Enter para validación final
    if (e.which == 13) {
        e.preventDefault();
        if (cambio < 0) {
            Swal.fire({
                position: 'top-end',
                icon: 'warning',
                title: 'El efectivo es insuficiente',
                showConfirmButton: false,
                timer: 2200
            })
            document.getElementById("efectivos").focus();
        }
    }
}
//cerrar
function cerrarVenta() {

    $('#cerrarVenta').modal('show');
    document.getElementById("valor_pagar").value = totalPago;
}

//generar venta
function generarVenta() {

    if (efectivos == "") {
        Swal.fire({
            position: 'top-end',
            icon: 'info',
            title: 'El campo efectivo no puede estar vacío ',
            showConfirmButton: false,
            timer: 2200
        })

    } else {

        const swalWithBootstrapButtons = Swal.mixin({
            customClass: {
                confirmButton: 'btn btn-success',
                cancelButton: 'btn btn-danger'
            },
            buttonsStyling: false
        })
        swalWithBootstrapButtons.fire({
            title: '¿Está seguro de realizar la compra?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Si, Aceptar!',
            cancelButtonText: 'No, cancel!',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                let base_url = getBaseURL();

                const url = base_url + "Ventas/registrarVenta/";
                const frm = document.getElementById("frmVentas");
                const formData = new FormData(frm);
                formData.append('efectivos', efectivos || document.getElementById("efectivos").value || 0);
                const http = new XMLHttpRequest();
                http.open("POST", url, true);
                http.send(formData);
                http.onreadystatechange = function() {
                    $('#cerrarVenta').modal('hide');
                    if (this.readyState == 4 && this.status == 200) {
                        let resp;
                        try {
                            resp = JSON.parse(this.responseText);
                        } catch (err) {
                            window.location.href = base_url;
                            return;
                        }
                        if (resp.modificado == true) {
                            swalWithBootstrapButtons.fire(
                                'Venta generada!',
                                resp.post,
                                'success',
                            );
                            const ruta = base_url + 'Ventas/imprimirPDF/' + resp.id_venta;
                            window.open(ruta);
                            setTimeout(() => {
                                window.location.reload();
                            }, 300);
                        } else {
                            swalWithBootstrapButtons.fire(
                                'Venta Cancelado!',
                                resp.post,
                                'error'
                            );
                        }
                    }
                }

            } else if (
                /* Read more about handling dismissals below */
                result.dismiss === Swal.DismissReason.cancel
            ) {
                swalWithBootstrapButtons.fire(
                    'Cancelado!',
                    'La compra no se realizó',
                    'error'
                )
            }
        })

    }
}


//anular compra
function btnAnularV(id) {
    const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
            confirmButton: 'btn btn-success',
            cancelButton: 'btn btn-danger'
        },
        buttonsStyling: false
    })
    swalWithBootstrapButtons.fire({
        title: '¿Está seguro de anular la venta?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Si, Aceptar!',
        cancelButtonText: 'No, cancel!',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            let base_url = getBaseURL();

            const url = base_url + "Ventas/anularVenta/" + id;
            const http = new XMLHttpRequest();
            http.open("GET", url, true);
            http.send();
            http.onreadystatechange = function() {

                if (this.readyState == 4 && this.status == 200) {
                    const resp = JSON.parse(this.responseText);

                    if (resp.modificado == true) {
                        swalWithBootstrapButtons.fire(
                            'Atención!',
                            resp.post,
                            'success',
                        );
                        setTimeout(() => {
                            window.location.reload();
                        }, 300);
                    } else {
                        swalWithBootstrapButtons.fire(
                            'Atención!',
                            resp.msg,
                            'error'
                        );
                    }

                }
            }

        } else if (
            /* Read more about handling dismissals below */
            result.dismiss === Swal.DismissReason.cancel
        ) {
            swalWithBootstrapButtons.fire(
                'Cancelado!',
                'La anulación de la venta no se realizó',
                'error'
            )
        }
    })
}
//hostorial ventas
document.addEventListener("DOMContentLoaded", function() {
    let base_url = getBaseURL();
    
    // Verificar si hay productos en el carrito al cargar la página
    verificarCarritoExistente();

    $('#tableHistorialVentas').dataTable({
        "language": { "url": "https://cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json" },
        dom: 'lBfrtip',
        "columnDefs": [

            { 'className': "textcenter", "targets": [4] }, //status  
            { 'className': "textcenter", "targets": [5] }, //status           
        ],
        "ajax": {
            "url": " " + base_url + "Ventas/listar_historial",
            "dataSrc": ""
        },
        "columns": [
            { "data": "id" },
            { "data": "nombre" },
            { "data": "total", render: $.fn.dataTable.render.number('.', ',', 2) },
            { "data": "fecha" },
            { "data": "estado" },
            { "data": "acciones" },

        ],
        buttons: [{
                "extend": "copyHtml5",
                "text": "<i class='far fa-copy'></i> Copiar",
                "titleAttr": "Copiar",
                "className": "btn btn-secondary",
                "exportOptions": {
                    "columns": [0, 1, 2, 3, 4]
                }
            }, {
                "extend": "excelHtml5",
                "text": "<i class='fas fa-file-excel'></i> Excel",
                "titleAttr": "Expotar a Excel",
                "className": "btn btn-success",
                "exportOptions": {
                    "columns": [0, 1, 2, 3, 4]
                }
            }, {
                "extend": "pdfHtml5",
                "text": "<i class='fas fa-file-pdf'></i> PDF",
                "titleAttr": "Exportar a PDF",
                "className": "btn btn-danger",
                "exportOptions": {
                    "columns": [0, 1, 2, 3, 4]
                }
            }, {
                "extend": "csvHtml5",
                "text": "<i class='faa fa-file-csv'></i> CSV",
                "titleAttr": "Eportar",
                "className": "btn btn-secondary",
                "exportOptions": {
                    "columns": [0, 1, 2, 3, 4]
                }
            },

        ],
        "resonsieve": "true",
        "bDestroy": true,
        "iDisplayLength": 10,
        "order": [
            [0, "desc"]
        ]
    });


})