$(document).ready(function () {

    $("#enviarFuncionario").click(function (event) {

        event.preventDefault();

        let nome = $("#nome").val();
        let email = $("#email").val();
        let cargo = $("#cargo").val();
        let senha = $("#senha").val();
        let confirmar_senha = $("#confirmar_senha").val();

        let usuario_id = $.cookie("usuario_id");
        let token = $.cookie("token");

        if (nome == "" || email == "" || cargo == "" || senha == "" || confirmar_senha == "") {

            Swal.fire({
                icon: "error",
                title: "Erro",
                text: "Preencha todos os campos."
            });

            return;
        }

        if (senha != confirmar_senha) {

            Swal.fire({
                icon: "error",
                title: "Erro",
                text: "As senhas não são iguais."
            });

            return;
        }

        if (senha.length < 6) {

            Swal.fire({
                icon: "error",
                title: "Erro",
                text: "A senha deve ter pelo menos 6 caracteres."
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
        formData.append("nome", nome);
        formData.append("email", email);
        formData.append("cargo", cargo);
        formData.append("senha", senha);
        formData.append("confirmar_senha", confirmar_senha);
        formData.append("usuario_id", usuario_id);
        formData.append("token", token);

        if (file) {
            formData.append("imagem", file);
        }

        $.ajax({

            type: "POST",
            url: $("#formFuncionario").attr("action"),
            data: formData,
            processData: false,
            contentType: false,

            success: function (response) {

                Swal.fire({
                    icon: "success",
                    title: "Sucesso!",
                    text: "Funcionário cadastrado com sucesso."
                }).then(function () {

                    window.location.href = $("#formFuncionario").data("list-page-url");

                });

            },

            error: function () {

                Swal.fire({
                    icon: "error",
                    title: "Erro",
                    text: "Não foi possível cadastrar o funcionário."
                });

            }

        });

    });


    // VISUALIZAR IMAGEM
    $("#imagem").change(function () {

        let file = $("#imagem")[0].files[0];

        if (file) {

            let imagem = URL.createObjectURL(file);

            $("#previewImagem").attr("src", imagem).show();

        }

    });

});
