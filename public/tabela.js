$(document).ready(function () {
    $(document).on('click', '.js-excluir-funcionario', function () {
        const $botao = $(this);
        const usuarioId = $.cookie('usuario_id');
        const token = $.cookie('token');

        Swal.fire({
            title: 'Excluir funcionário?',
            text: 'Deseja realmente excluir este funcionário?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sim, excluir!',
            cancelButtonText: 'Cancelar'
        }).then(function (resultado) {
            if (!resultado.isConfirmed) {
                return;
            }

            $botao.prop('disabled', true);

            $.ajax({
                type: 'DELETE',
                url: $botao.data('url'),
                data: {
                    id_funcionario: $botao.data('id'),
                    usuario_id: usuarioId,
                    token: token
                },
                dataType: 'json',
                headers: {
                    Accept: 'application/json'
                }
            }).done(function (response) {
                if (!response.success) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro!',
                        text: response.mensagem || 'Não foi possível excluir o funcionário.'
                    });

                    return;
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Excluído!',
                    text: response.mensagem
                }).then(function () {
                    window.location.reload();
                });
            }).fail(function (xhr) {
                let mensagem = 'Não foi possível excluir o funcionário.';

                if (xhr.responseJSON) {
                    if (xhr.responseJSON.errors) {
                        mensagem = Object.keys(xhr.responseJSON.errors)
                            .map(function (campo) {
                                return xhr.responseJSON.errors[campo].join('\n');
                            })
                            .join('\n');
                    } else if (xhr.responseJSON.mensagem || xhr.responseJSON.message) {
                        mensagem = xhr.responseJSON.mensagem || xhr.responseJSON.message;
                    }
                }

                Swal.fire({
                    icon: 'error',
                    title: 'Erro!',
                    text: mensagem
                });
            }).always(function () {
                $botao.prop('disabled', false);
            });
        });
    });
});
