
$(document).ready(function() {
    cargarResumen();
    cargarTransacciones();
    
    $('#formTransaccion').on('submit', agregarTransaccion);
    $('#formUsuario').on('submit', agregarUsuario);
    
    $('#menuInicio').on('click', function(e) {
        e.preventDefault();
        mostrarSeccion('transacciones');
        $(this).addClass('active');
        $('#menuUsuarios').removeClass('active');
    });
    
    $('#menuUsuarios').on('click', function(e) {
        e.preventDefault();
        mostrarSeccion('usuarios');
        cargarUsuarios();
        $(this).addClass('active');
        $('#menuInicio').removeClass('active');
    });
    
    $('#btnLogout').on('click', function(e) {
        e.preventDefault();
        logout();
    });
});

function mostrarSeccion(seccion) {
    if (seccion === 'usuarios') {
        $('#seccionTransacciones').hide();
        $('#seccionUsuarios').show();
    } else {
        $('#seccionUsuarios').hide();
        $('#seccionTransacciones').show();
    }
}

function cargarResumen() {
    $.ajax({
        url: 'api/transacciones.php?accion=resumen',
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            if (data.success) {
                $('#totalIngresos').text(formatearMoneda(data.data.ingresos));
                $('#totalEgresos').text(formatearMoneda(data.data.egresos));
                $('#totalGanancias').text(formatearMoneda(data.data.ganancias));
                
                const cardGanancias = $('#totalGanancias').closest('.card');
                if (data.data.ganancias >= 0) {
                    cardGanancias.removeClass('bg-danger').addClass('bg-info');
                } else {
                    cardGanancias.removeClass('bg-info').addClass('bg-danger');
                }
            }
        },
        error: function(xhr, status, error) {
            console.error('Error al cargar resumen:', error);
        }
    });
}

function cargarTransacciones() {
    $.ajax({
        url: 'api/transacciones.php?accion=listar',
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            if (data.success) {
                mostrarTransacciones(data.data);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error al cargar transacciones:', error);
            $('#tablaTransacciones').html(
                '<tr><td colspan="5" class="text-center text-danger">Error al cargar transacciones</td></tr>'
            );
        }
    });
}

function mostrarTransacciones(transacciones) {
    const tbody = $('#tablaTransacciones');
    
    if (transacciones.length === 0) {
        tbody.html('<tr><td colspan="5" class="text-center">No hay transacciones registradas</td></tr>');
        return;
    }
    
     let html = transacciones.map(t => `
        <tr>
            <td>${formatearFecha(t.fecha)}</td>
            <td><span class="badge ${t.tipo === 'ingreso' ? 'badge-ingreso' : 'badge-egreso'}">${capitalize(t.tipo)}</span></td>
            <td>${t.descripcion}</td>
            <td class="${t.tipo === 'ingreso' ? 'text-success' : 'text-danger'} fw-bold">
                ${t.tipo === 'ingreso' ? '+' : '-'}${formatearMoneda(t.monto)}
            </td>
            <td>
                <button class="btn btn-danger btn-sm btn-accion" onclick="eliminarTransaccion(${t.id})">
                    Eliminar
                </button>
            </td>
        </tr>
    `).join('');
    tbody.html(html);
}

function agregarTransaccion(e) {
    e.preventDefault();
    
    const formData = {
        accion: 'crear',
        tipo: $('#tipo').val(),
        monto: parseFloat($('#monto').val()),
        descripcion: $('#descripcion').val()
    };
    
    $.ajax({
        url: 'api/transacciones.php',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify(formData),
        dataType: 'json',
        success: function(data) {
            if (data.success) {
                mostrarMensaje('Transacción agregada correctamente', 'success');
                $('#formTransaccion')[0].reset();
                cargarResumen();
                cargarTransacciones();
            } else {
                mostrarMensaje(data.message || 'Error al agregar transacción', 'danger');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error:', error);
            mostrarMensaje('Error al procesar la solicitud', 'danger');
        }
    });
}

function eliminarTransaccion(id) {
    if (!confirm('¿Está seguro de eliminar esta transacción?')) {
        return;
    }
    
    $.ajax({
        url: `api/transacciones.php?accion=eliminar&id=${id}`,
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            if (data.success) {
                mostrarMensaje('Transacción eliminada', 'success');
                cargarResumen();
                cargarTransacciones();
            } else {
                mostrarMensaje(data.message || 'Error al eliminar', 'danger');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error:', error);
            mostrarMensaje('Error al procesar la solicitud', 'danger');
        }
    });
}

function mostrarMensaje(mensaje, tipo) {
    $('#mensajeFormulario').html(`
        <div class="alert alert-${tipo} alert-dismissible fade show alert-custom" role="alert">
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `);
    
    setTimeout(() => {
        $('#mensajeFormulario').html('');
    }, 3000);
}

function formatearMoneda(valor) {
    return '$' + new Intl.NumberFormat('es-CL', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(Math.round(parseFloat(valor)));
}

function formatearFecha(fecha) {
    const date = new Date(fecha);
    const dia = String(date.getDate()).padStart(2, '0');
    const mes = String(date.getMonth() + 1).padStart(2, '0');
    const anio = date.getFullYear();
    const hora = String(date.getHours()).padStart(2, '0');
    const minutos = String(date.getMinutes()).padStart(2, '0');
    
    return `${dia}/${mes}/${anio} ${hora}:${minutos}`;
}

function capitalize(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

function logout() {
    $.ajax({
        url: 'api/auth.php?accion=logout',
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            window.location.href = 'login.php';
        },
        error: function() {
            window.location.href = 'login.php';
        }
    });
}


function cargarUsuarios() {
    $.ajax({
        url: 'api/usuarios.php?accion=listar',
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            if (data.success) {
                mostrarUsuarios(data.data);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error al cargar usuarios:', error);
            $('#tablaUsuarios').html(
                '<tr><td colspan="5" class="text-center text-danger">Error al cargar usuarios</td></tr>'
            );
        }
    });
}

function mostrarUsuarios(usuarios) {
    const tbody = $('#tablaUsuarios');
    
    if (usuarios.length === 0) {
        tbody.html('<tr><td colspan="5" class="text-center">No hay usuarios registrados</td></tr>');
        return;
    }
    
    let html = usuarios.map(u => `
        <tr>
            <td>${u.username}</td>
            <td>${u.nombre}</td>
            <td>${u.email}</td>
            <td>${formatearFecha(u.fecha_creacion)}</td>
            <td>
                <button class="btn btn-danger btn-sm btn-accion" onclick="eliminarUsuario(${u.id})">
                    <i class="bi bi-trash"></i> Eliminar
                </button>
            </td>
        </tr>
    `).join('');
    tbody.html(html);
}

function agregarUsuario(e) {
    e.preventDefault();
    
    const formData = {
        accion: 'crear',
        username: $('#newUsername').val(),
        password: $('#newPassword').val(),
        nombre: $('#newNombre').val(),
        email: $('#newEmail').val()
    };
    
    $.ajax({
        url: 'api/usuarios.php',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify(formData),
        dataType: 'json',
        success: function(data) {
            if (data.success) {
                mostrarMensajeUsuario('Usuario creado correctamente', 'success');
                $('#formUsuario')[0].reset();
                cargarUsuarios();
            } else {
                mostrarMensajeUsuario(data.message || 'Error al crear usuario', 'danger');
            }
        },
        error: function(xhr, status, error) {
            const response = xhr.responseJSON;
            mostrarMensajeUsuario(response?.message || 'Error al procesar la solicitud', 'danger');
        }
    });
}

function eliminarUsuario(id) {
    if (!confirm('¿Está seguro de eliminar este usuario?')) {
        return;
    }
    
    $.ajax({
        url: `api/usuarios.php?accion=eliminar&id=${id}`,
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            if (data.success) {
                mostrarMensajeUsuario('Usuario eliminado', 'success');
                cargarUsuarios();
            } else {
                mostrarMensajeUsuario(data.message || 'Error al eliminar', 'danger');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error:', error);
            mostrarMensajeUsuario('Error al procesar la solicitud', 'danger');
        }
    });
}

function mostrarMensajeUsuario(mensaje, tipo) {
    $('#mensajeUsuario').html(`
        <div class="alert alert-${tipo} alert-dismissible fade show alert-custom" role="alert">
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `);
    
    setTimeout(() => {
        $('#mensajeUsuario').html('');
    }, 3000);
}
