$(document).ready(function() {
    // Verificar si ya hay sesión activa
    verificarSesion();
    
    $('#formLogin').on('submit', function(e) {
        e.preventDefault();
        login();
    });
});

function login() {
    const username = $('#username').val();
    const password = $('#password').val();
    
    $.ajax({
        url: 'api/auth.php',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({
            accion: 'login',
            username: username,
            password: password
        }),
        dataType: 'json',
        success: function(data) {
            if (data.success) {
                mostrarMensaje('Login exitoso. Redirigiendo...', 'success');
                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 1000);
            } else {
                mostrarMensaje(data.message || 'Error al iniciar sesión', 'danger');
            }
        },
        error: function(xhr, status, error) {
            const response = xhr.responseJSON;
            mostrarMensaje(response?.message || 'Error al conectar con el servidor', 'danger');
        }
    });
}

function verificarSesion() {
    $.ajax({
        url: 'api/auth.php?accion=verificar',
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            if (data.success && data.logged_in) {
                window.location.href = 'index.php';
            }
        }
    });
}

function mostrarMensaje(mensaje, tipo) {
    $('#mensajeLogin').html(`
        <div class="alert alert-${tipo} alert-dismissible fade show" role="alert">
            ${mensaje}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `);
}
