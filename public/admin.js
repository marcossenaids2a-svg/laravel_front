$(document).ready(function () {

    // Identificar links ativos do painel administrativo
    let paginaAtual = window.location.pathname;

    $('.menu-link').each(function () {

        let link = $(this).attr('href');

        if (link === paginaAtual) {
            $('.menu-link').removeClass('active');
            $(this).addClass('active');
        }

    });


    // Confirmação para sair do painel
    $('.logout-link').on('click', function (event) {

        event.preventDefault();

        let formularioLogout = $(this).closest('form');

        Swal.fire({
            title: 'Sair do painel administrativo?',
            text: 'Sua sessão será encerrada.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Sim, sair',
            cancelButtonText: 'Cancelar'
        }).then((result) => {

            if (result.isConfirmed && formularioLogout.length) {
                formularioLogout.trigger('submit');
            }

        });

    });


    // Efeito nos cards administrativos
    $('.stat-card').each(function (index) {

        $(this).hide().delay(index * 100).fadeIn(400);

    });


    // Efeito nos links administrativos
    $('.quick-link').hover(

        function () {
            $(this).css('background-color', '#f3f4f6');
        },

        function () {
            $(this).css('background-color', '#ffffff');
        }

    );


    // Atualização do ano
    $('.current-year').text(new Date().getFullYear());


    // Confirmação de ações administrativas
    $('.btn-excluir').on('click', function (event) {

        event.preventDefault();

        let link = $(this).attr('href');

        Swal.fire({
            title: 'Tem certeza?',
            text: 'Deseja realmente continuar com esta exclusão?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Sim, continuar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {

            if (result.isConfirmed && link) {
                window.location.href = link;
            }

        });

    });

});
