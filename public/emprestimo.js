$(document).ready(function () {
    function filtrarEmprestimos() {
        const busca = $('#busca').val().toLowerCase();
        const status = $('#filtroStatus').val();
        let encontrados = 0;

        $('#tabelaEmprestimos tbody tr').each(function () {
            const linha = $(this);
            if (linha.find('td[colspan]').length > 0) {
                return true;
            }

            const mostrar = linha.text().toLowerCase().includes(busca)
                && (!status || linha.attr('data-status') === status);

            linha.toggle(mostrar);
            if (mostrar) {
                encontrados++;
            }
        });

        $('#semResultados').toggleClass('d-none', encontrados > 0);
    }

    $('#busca').on('input', filtrarEmprestimos);
    $('#filtroStatus').on('change', filtrarEmprestimos);
    filtrarEmprestimos();
});
