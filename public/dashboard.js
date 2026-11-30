$(document).ready(function () {

    // Identificar a página atual e ativar o menu
    let paginaAtual = window.location.pathname;

    $('.menu-link').each(function () {

        let link = $(this).attr('href');

        if (link && new URL(link, window.location.origin).pathname === paginaAtual) {

            $('.menu-link').removeClass('active');
            $(this).addClass('active');

        }

    });


    // Confirmação para sair do sistema
    $('.logout-link').on('click', function (event) {

        event.preventDefault();

        let formularioLogout = $(this).closest('form');

        Swal.fire({
            title: 'Deseja sair?',
            text: 'Você realmente deseja encerrar sua sessão?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Sim, sair',
            cancelButtonText: 'Cancelar'
        }).then(function (resultado) {

            if (resultado.isConfirmed && formularioLogout.length > 0) {
                formularioLogout.trigger('submit');
            }

        });

    });


    // Animação dos cards
    $('.stat-card').each(function (index) {

        $(this)
            .css({
                opacity: 0,
                transform: 'translateY(12px)'
            })
            .delay(index * 100)
            .animate({
                opacity: 1
            }, 400, function () {

                $(this).css('transform', 'translateY(0)');

            });

    });


    // Efeito nos acessos rápidos
    $('.quick-link').hover(

        function () {

            $(this).css({
                backgroundColor: '#f3f4f6',
                transition: '0.2s'
            });

        },

        function () {

            $(this).css({
                backgroundColor: '#ffffff'
            });

        }

    );


    // Atualizar ano automaticamente
    $('.current-year').text(new Date().getFullYear());


    // Exibir data atual
    let dataAtual = new Date();

    $('.welcome-date').text(
        dataAtual.toLocaleDateString('pt-BR', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        })
    );


    // Mensagem no console
    console.log('Dashboard do usuário carregado com sucesso!');

});
