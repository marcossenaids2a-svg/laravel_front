$(document).ready(function () {

    function atualizarLista() {
        let busca = $("#buscaMaterial").val().toLowerCase();
        let estado = $("#filtroEstado").val().toLowerCase();
        let encontrados = 0;

        $("#tabelaMateriais tbody tr").each(function () {
            let linha = $(this);

            if (linha.find("td[colspan]").length > 0) {
                return true;
            }

            let correspondeBusca = linha.text().toLowerCase().includes(busca);
            let correspondeEstado = estado == "" || String(linha.attr("data-estado")).toLowerCase() == estado;
            let mostrar = correspondeBusca && correspondeEstado;

            linha.toggle(mostrar);
            if (mostrar) {
                encontrados++;
            }
        });

        $("#semResultados").toggleClass("d-none", encontrados > 0 || $("#tabelaMateriais tbody tr[data-delete-url]").length == 0);
        $("#contadorMateriais").text(encontrados + (encontrados == 1 ? " material" : " materiais"));
    }

    $("#buscaMaterial").on("input", function () {
        atualizarLista();
    });

    $("#filtroEstado").change(function () {
        atualizarLista();
    });

    $(document).on("click", ".excluirMaterial", function () {
        let linha = $(this).closest("tr");

        Swal.fire({
            icon: "warning",
            title: "Excluir material?",
            text: "O registro e a foto serão removidos permanentemente.",
            showCancelButton: true,
            confirmButtonText: "Sim, excluir",
            cancelButtonText: "Cancelar",
            confirmButtonColor: "#ff0000"
        }).then(function (resultado) {
            if (!resultado.isConfirmed) {
                return;
            }

            let usuario_id = $.cookie("usuario_id");
            let token = $.cookie("token");

            $.ajax({
                type: "DELETE",
                url: linha.data("delete-url"),
                data: { usuario_id: usuario_id, token: token },
                success: function (response) {
                    if (response.erro == "n") {
                        linha.remove();
                        if ($("#tabelaMateriais tbody tr[data-delete-url]").length == 0) {
                            $("#tabelaMateriais tbody").html('<tr><td colspan="11" class="text-center text-muted py-5">Nenhum material cadastrado.</td></tr>');
                        }
                        atualizarLista();
                        Swal.fire({ icon: "success", title: "Excluído", text: "Material excluído com sucesso." });
                    } else {
                        Swal.fire({ icon: "error", title: "Erro", text: response.mensagem || "Não foi possível excluir o material." });
                    }
                },
                error: function () {
                    Swal.fire({ icon: "error", title: "Erro", text: "Não foi possível excluir o material. Ele pode estar vinculado a um empréstimo ou pedido." });
                }
            });
        });
    });

    atualizarLista();

});
