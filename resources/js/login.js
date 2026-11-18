$(document).ready(function () {

    // Identificar o link ativo do menu
    let paginaAtual = window.location.pathname;

    $('.menu-link').each(function () {

        let link = $(this).attr('href');

        if (link === paginaAtual) {
            $('.menu-link').removeClass('active');
            $(this).addClass('active');
        }

    });


    // Confirmar saída do sistema
    $('.logout-link').on('click', function (event) {

        event.preventDefault();

        let linkLogout = $(this).attr('href');

        Swal.fire({
            title: 'Deseja sair?',
            text: 'Você realmente deseja sair do sistema?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Sim, sair',
            cancelButtonText: 'Cancelar'
        }).then((result) => {

            if (result.isConfirmed) {
                window.location.href = linkLogout;
            }

        });

    });


    // Atualizar o ano automaticamente
    $('.current-year').text(new Date().getFullYear());


    // Animação dos cards
    $('.stat-card').each(function (index) {

        $(this).css({
            'opacity': '0',
            'transform': 'translateY(10px)'
        });

        $(this).delay(index * 100).animate({
            opacity: 1
        }, 400);

        $(this).css('transform', 'translateY(0)');

    });


    // Efeito visual nos acessos rápidos
    $('.quick-link').hover(

        function () {
            $(this).css('background-color', '#f9fafb');
        },

        function () {
            $(this).css('background-color', '#ffffff');
        }

    );

});
