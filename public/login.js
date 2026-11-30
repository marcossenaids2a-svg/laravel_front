$(document).ready(function() {

    // ==========================================
    // LOGIN
    // ==========================================

    $('#entrar').click(function(event) {

        event.preventDefault();

        var email = $('#email').val();
        var senha = $('#senha').val();

        if (email === "" || senha === "") {

            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Preencha todos os campos!',
            });

            return;
        }

        var letras = senha.length;

        console.log(letras);

        if (letras < 6) {

            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'A senha deve ter pelo menos 6 caracteres!',
            });

            return;
        }

        // ==========================================
        // REQUISIÇÃO AJAX
        // ==========================================

        $.ajax({

            url: '../api/login',
            type: 'POST',

            data: {
                email: email,
                senha: senha
            },

            success: function(response) {

                console.log(response);

                if (response.erro == 'n') {

                    $.cookie('token', response.token, {
                        expires: 7,
                        path: '/'
                    });

                    $.cookie('usuario_id', response.usuario_id, {
                        expires: 7,
                        path: '/'
                    });

                    setTimeout(function() {
                        window.location.href = '../Hometeste';
                    }, 3000);

                } else {

                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: response.message
                    });

                }

            },

            error: function(response) {

                Swal.fire({
                    icon: 'error',
                    title: 'Erro',
                    text: response.responseJSON?.message ||
                        'Não foi possível realizar o login. Tente novamente.'
                });

            }

        });

    });


    // ==========================================
    // MOSTRAR / OCULTAR SENHA
    // ==========================================

    $('#toggleSenha').on('click', function() {

        const campo = $('#senha');

        const senhaOculta = campo.attr('type') === 'password';

        campo.attr('type', senhaOculta ? 'text' : 'password');

        $(this).text(senhaOculta ? 'Ocultar' : 'Mostrar');

        $(this).attr(
            'aria-label',
            senhaOculta ? 'Ocultar senha' : 'Mostrar senha'
        );

    });

});
