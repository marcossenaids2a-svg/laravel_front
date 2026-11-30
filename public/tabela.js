$(document).ready(function(){

});

// Excluir funcionário
function deleta_funcionario(id_funcionario){

    let usuario_id = $.cookie('usuario_id');
    let token = $.cookie('token');

    Swal.fire({
        title: 'Tem certeza?',
        text: 'Deseja realmente excluir este funcionário?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sim, excluir!',
        cancelButtonText: 'Cancelar'

    }).then((resultado) => {

        if(resultado.isConfirmed){

            $.ajax({

                type: "DELETE",
                url: "/api/deletar_usuario",

                data: {
                    id_funcionario: id_funcionario,
                    usuario_id: usuario_id,
                    token: token
                },

                success: function(response){

                    if(response.erro == 'n'){

                        Swal.fire({
                            icon: 'success',
                            title: 'Excluído!',
                            text: response.message
                        }).then(() => {
                            location.reload();
                        });

                    } else {

                        Swal.fire({
                            icon: 'error',
                            title: 'Erro!',
                            text: response.message
                        });

                    }

                },

                error: function(){

                    Swal.fire({
                        icon: 'error',
                        title: 'Erro!',
                        text: 'Não foi possível excluir o funcionário.'
                    });

                }

            });

        }

    });

}
