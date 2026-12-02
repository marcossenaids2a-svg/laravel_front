$(document).ready(function () {

    $("#editar").click(function () {

        if (
            $("#codigo").val() == "" ||
            $("#nome").val() == "" ||
            $("#id_categoria").val() == "" ||
            $("#id_localizacao").val() == "" ||
            $("#quantidade").val() == "" ||
            $("#quantidade_disponivel").val() == "" ||
            $("#quantidade_minima").val() == "" ||
            $("#estado").val() == "" ||
            $("#tipo_material").val() == ""
        ) {
            Swal.fire({
                icon: "error",
                title: "Atenção",
                text: "Preencha todos os campos obrigatórios."
            });

            return;
        }

        let usuario_id = $.cookie("usuario_id");
        let token = $.cookie("token");

        let imagem = $("#imagem")[0].files[0];

        if (imagem && imagem.size > 100000000) {
            Swal.fire({
                icon: "warning",
                title: "Atenção",
                text: "A imagem não pode passar de 100 MB."
            });

            return;
        }

        let dados = new FormData();

        dados.append("id_material", $("#id_material").val());
        dados.append("codigo", $("#codigo").val());
        dados.append("nome", $("#nome").val());
        dados.append("descricao", $("#descricao").val());
        dados.append("id_categoria", $("#id_categoria").val());
        dados.append("id_localizacao", $("#id_localizacao").val());
        dados.append("quantidade", $("#quantidade").val());
        dados.append("quantidade_disponivel", $("#quantidade_disponivel").val());
        dados.append("quantidade_minima", $("#quantidade_minima").val());
        dados.append("estado", $("#estado").val());
        dados.append("tipo_material", $("#tipo_material").val());
        dados.append("usuario_id", usuario_id);
        dados.append("token", token);

        if (imagem) {
            dados.append("imagem", imagem);
        }

        $.ajax({
            type: "POST",
            url: $("#formEditarMaterial").data("url"),
            data: dados,
            processData: false,
            contentType: false,

            success: function (response) {

                if (response.erro == "n") {

                    Swal.fire({
                        icon: "success",
                        title: "Sucesso!",
                        text: "Material alterado com sucesso."
                    }).then(function () {
                        window.location.href = "/materiais";
                    });

                } else {

                    Swal.fire({
                        icon: "error",
                        title: "Erro",
                        text: response.mensagem || "Não foi possível alterar o material."
                    });

                }
            },

            error: function (erro) {

                console.log(erro);

                Swal.fire({
                    icon: "error",
                    title: "Erro",
                    text: "Erro ao alterar o material."
                });

            }
        });

    });

});