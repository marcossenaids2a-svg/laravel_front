$(document).ready(function() {

    $('#formFuncionario').submit(function(e) {

        e.preventDefault();

        if (
            $('#nome').val().trim() === '' ||
            $('#email').val().trim() === '' ||
            $('#cargo').val().trim() === '' ||
            $('#senha').val() === '' ||
            $('#confirmar_senha').val() === ''
        ) {

            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: 'Por favor, preencha todos os campos.'
            });

            return false;
        }

        if ($('#senha').val() !== $('#confirmar_senha').val()) {

            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: 'As senhas não são iguais.'
            });

            return false;
        }

        $.ajax({

            type: 'POST',
            url: $(this).attr('action'),

            data: {
                nome: $('#nome').val(),
                email: $('#email').val(),
                cargo: $('#cargo').val(),
                senha: $('#senha').val(),
                confirmar_senha: $('#confirmar_senha').val(),
                _token: $('input[name="_token"]').val()
            },

            success: function(response) {

                if (response.success) {

                    Swal.fire({
                        icon: 'success',
                        title: 'Sucesso!',
                        text: response.message
                    });

                    $('#formFuncionario')[0].reset();

                } else {

                    Swal.fire({
                        icon: 'error',
                        title: 'Erro!',
                        text: response.message || 'Não foi possível cadastrar.'
                    });

                }

            },

            error: function(xhr) {

                let mensagem = 'Erro ao cadastrar funcionário.';

                if (xhr.responseJSON) {

                    if (xhr.responseJSON.errors) {

                        mensagem = Object.values(xhr.responseJSON.errors)
                            .flat()
                            .join('\n');

                    } else if (xhr.responseJSON.message) {

                        mensagem = xhr.responseJSON.message;

                    }

                }

                Swal.fire({
                    icon: 'error',
                    title: 'Erro!',
                    text: mensagem
                });

            }

        });

    });

});
