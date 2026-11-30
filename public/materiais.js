$(document).ready(function () {
    function filtrarMateriais() {
        const busca = $('#buscaMaterial').val().toLowerCase();
        const categoria = $('#filtroCategoria').val();
        const disponibilidade = $('#filtroDisponibilidade').val();
        let encontrados = 0;

        $('#tabelaMateriais tbody tr').each(function () {
            const linha = $(this);
            if (linha.find('td[colspan]').length > 0) {
                return true;
            }

            const correspondeBusca = linha.text().toLowerCase().includes(busca);
            const correspondeCategoria = !categoria || linha.attr('data-categoria') === categoria;
            const correspondeDisponibilidade = !disponibilidade || linha.attr('data-disponibilidade') === disponibilidade;
            const mostrar = correspondeBusca && correspondeCategoria && correspondeDisponibilidade;

            linha.toggle(mostrar);
            if (mostrar) {
                encontrados++;
            }
        });

        $('#semResultados').toggleClass('d-none', encontrados > 0);
        $('#contadorMateriais').text('Exibindo ' + encontrados + (encontrados === 1 ? ' material' : ' materiais'));
    }

    $('#buscaMaterial').on('input', filtrarMateriais);
    $('#filtroCategoria, #filtroDisponibilidade').on('change', filtrarMateriais);
    filtrarMateriais();
});
