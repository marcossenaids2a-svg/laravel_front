$(document).ready(function(){

    $("#cadastrar").click(function(){

        if(
            $("#codigo").val() == "" ||
            $("#nome").val() == "" ||
            $("#id_categoria").val() == "" ||
            $("#id_localizacao").val() == "" ||
            $("#quantidade").val() == "" ||
            $("#quantidade_disponivel").val() == "" ||
            $("#quantidade_minima").val() == "" ||
            $("#estado").val() == "" ||
            $("#tipo_material").val() == "" ||
            !$("#imagem")[0].files[0]
        ){

            Swal.fire({
                icon: "error",
                title: "Atenção",
                text: "Preencha todos os campos e selecione uma imagem."
            });

            return;
        }

        let usuario_id = $.cookie("usuario_id");
        let token = $.cookie("token");

        let imagem = $("#imagem")[0].files[0];

        if(imagem.size > 100000000){

            Swal.fire({
                icon: "warning",
                title: "Atenção",
                text: "A imagem deve ter no máximo 100 MB."
            });

            return;
        }

        let dados = new FormData();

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
        dados.append("imagem", imagem);
        dados.append("usuario_id", usuario_id);
        dados.append("token", token);

        $.ajax({
            type: "POST",
            url: $("#formCadastroMaterial").data("url"),
            data: dados,
            processData: false,
            contentType: false,

            success: function(response){

                if(response.erro == "n"){

                    Swal.fire({
                        icon: "success",
                        title: "Sucesso",
                        text: "Material cadastrado com sucesso."
                    }).then(function(){
                        window.location.href = "/materiais";
                    });

                }else{

                    Swal.fire({
                        icon: "error",
                        title: "Erro",
                        text: response.mensagem || "Erro ao cadastrar material."
                    });

                }

            },

            error: function(erro){

                console.log(erro);

                Swal.fire({
                    icon: "error",
                    title: "Erro",
                    text: "Não foi possível cadastrar o material."
                });

            }
        });

    });

});