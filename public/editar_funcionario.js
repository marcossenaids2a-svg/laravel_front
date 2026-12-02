$(document).ready(function () {

    let funcionario_id = $("#formFuncionario").data("edit-id");

    // CARREGAR DADOS DO FUNCIONÁRIO
    if (funcionario_id != "") {

        $("#funcionario_id").val(funcionario_id);

        $.ajax({

            type: "GET",
            url: $("#formFuncionario").data("resource-url") + "/" + funcionario_id,

            success: function (response) {

                $("#nome").val(response.nome);
                $("#email").val(response.email);
                $("#cargo").val(response.cargo);

                if (response.imagem_url != "") {
                    $("#previewImagem").attr("src", response.imagem_url).show();
                }

                $("#camposSenha").hide();

                $("#formFuncionarioTitulo").text("Editar Funcionário");
                $("#enviarFuncionario").text("Salvar alterações");
                $("#cancelarEdicao").show();

            },

            error: function () {

                Swal.fire({
                    icon: "error",
                    title: "Erro",
                    text: "Não foi possível carregar o funcionário."
                });

            }

        });

    }


    // SALVAR ALTERAÇÕES
    $("#enviarFuncionario").click(function (event) {

        event.preventDefault();

        let nome = $("#nome").val();
        let email = $("#email").val();
        let cargo = $("#cargo").val();

        let usuario_id = $.cookie("usuario_id");
        let token = $.cookie("token");

        if (nome == "" || email == "" || cargo == "") {

            Swal.fire({
                icon: "error",
                title: "Erro",
                text: "Preencha todos os campos."
            });

            return;
        }

        let file = $("#imagem")[0].files[0];

        if (file && file.size > 100000000) {

            Swal.fire({
                icon: "warning",
                title: "Imagem muito grande",
                text: "A imagem deve ter no máximo 100 MB."
            });

            return;
        }

        if (file && !["image/jpeg", "image/png", "image/webp"].includes(file.type)) {

            Swal.fire({
                icon: "error",
                title: "Erro",
                text: "Utilize JPG, PNG ou WEBP."
            });

            return;
        }

        let formData = new FormData();

        formData.append("_token", $('input[name="_token"]').val());
        formData.append("_method", "PUT");
        formData.append("nome", nome);
        formData.append("email", email);
        formData.append("cargo", cargo);
        formData.append("usuario_id", usuario_id);
        formData.append("token", token);

        if (file) {
            formData.append("imagem", file);
        }

        $.ajax({

            type: "POST",
            url: $("#formFuncionario").data("resource-url") + "/" + funcionario_id,
            data: formData,
            processData: false,
            contentType: false,

            success: function (response) {

                Swal.fire({
                    icon: "success",
                    title: "Sucesso!",
                    text: "Funcionário atualizado com sucesso."
                }).then(function () {

                    window.location.href = $("#formFuncionario").data("list-page-url");

                });

            },

            error: function () {

                Swal.fire({
                    icon: "error",
                    title: "Erro",
                    text: "Não foi possível atualizar o funcionário."
                });

            }

        });

    });


    // VISUALIZAR NOVA IMAGEM
    $("#imagem").change(function () {

        let file = $("#imagem")[0].files[0];

        if (file) {

            let imagem = URL.createObjectURL(file);

            $("#previewImagem").attr("src", imagem).show();

        }

    });


    // CANCELAR EDIÇÃO
    $("#cancelarEdicao").click(function () {

        window.location.href = $("#formFuncionario").data("list-page-url");

    });

});
