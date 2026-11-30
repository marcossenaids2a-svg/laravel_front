$(function () {
    const $form = $('#formFuncionario');
    const $preview = $('#previewImagem');
    const $botaoEnviar = $('#enviarFuncionario');
    const $botaoCancelar = $('#cancelarEdicao');

    function mostrarErro(xhr) {
        let mensagem = 'Ocorreu um erro ao processar o funcionário.';

        if (xhr.responseJSON) {
            if (xhr.responseJSON.errors) {
                mensagem = Object.keys(xhr.responseJSON.errors)
                    .map(function (campo) {
                        return xhr.responseJSON.errors[campo].join('\n');
                    })
                    .join('\n');
            } else if (xhr.responseJSON.message) {
                mensagem = xhr.responseJSON.message;
            }
        }

        Swal.fire({
            icon: 'error',
            title: 'Erro!',
            text: mensagem
        });
    }

    function encerrarEdicao() {
        const imagemAtual = $preview.attr('src') || '';

        if (imagemAtual.indexOf('blob:') === 0) {
            window.URL.revokeObjectURL(imagemAtual);
        }

        $form[0].reset();
        $('#funcionario_id').val('');
        $('#camposSenha').show().find(':input').prop({
            required: true,
            disabled: false
        });
        $('#previewImagem').attr('src', '').hide();
        $('#formFuncionarioTitulo').text('Cadastro de Funcionário');
        $botaoEnviar.text('Cadastrar funcionário');
        $botaoCancelar.hide();
    }

    function carregarFuncionario(id) {
        $.ajax({
            type: 'GET',
            url: $form.data('resource-url') + '/' + encodeURIComponent(id),
            dataType: 'json',
            headers: {
                Accept: 'application/json'
            }
        }).done(function (funcionario) {
            $('#funcionario_id').val(funcionario.id);
            $('#nome').val(funcionario.nome);
            $('#email').val(funcionario.email);
            $('#cargo').val(funcionario.cargo);
            $('#imagem').val('');

            if (funcionario.imagem_url) {
                $preview.attr('src', funcionario.imagem_url).show();
            } else {
                $preview.attr('src', '').hide();
            }

            $('#camposSenha').hide().find(':input').prop({
                required: false,
                disabled: true
            }).val('');
            $('#formFuncionarioTitulo').text('Editar Funcionário');
            $botaoEnviar.text('Salvar alterações');
            $botaoCancelar.show();
            $('html, body').animate({
                scrollTop: $form.offset().top
            }, 300);
        }).fail(mostrarErro);
    }

    $form.on('submit', function (event) {
        event.preventDefault();

        const isEditing = Boolean($('#funcionario_id').val());
        const nome = String($('#nome').val() || '').trim();
        const email = String($('#email').val() || '').trim();
        const cargo = String($('#cargo').val() || '').trim();
        const senha = String($('#senha').val() || '');
        const confirmarSenha = String($('#confirmar_senha').val() || '');
        const arquivo = $('#imagem')[0].files[0];

        if (!nome || !email || !cargo) {
            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: 'Preencha nome, e-mail e cargo.'
            });

            return;
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: 'Informe um e-mail válido.'
            });

            return;
        }

        if (!isEditing && (!senha || !confirmarSenha)) {
            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: 'Informe e confirme a senha.'
            });

            return;
        }

        if (!isEditing && senha !== confirmarSenha) {
            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: 'As senhas não são iguais.'
            });

            return;
        }

        if (!isEditing && senha.length < 6) {
            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: 'A senha deve ter pelo menos 6 caracteres.'
            });

            return;
        }

        if (arquivo) {
            const formatosPermitidos = ['image/jpeg', 'image/png', 'image/webp'];

            if ($.inArray(arquivo.type, formatosPermitidos) === -1) {
                Swal.fire({
                    icon: 'error',
                    title: 'Formato inválido!',
                    text: 'Utilize JPG, PNG ou WEBP.'
                });

                return;
            }

            if (arquivo.size > 200 * 1024 * 1024) {
                Swal.fire({
                    icon: 'error',
                    title: 'Imagem muito grande!',
                    text: 'A imagem não pode ultrapassar 200 MB.'
                });

                return;
            }
        }

        const formData = new FormData(this);
        formData.set('nome', nome);
        formData.set('email', email);
        formData.set('cargo', cargo);

        let url = $form.attr('action');

        if (isEditing) {
            url = $form.data('resource-url') + '/' + encodeURIComponent($('#funcionario_id').val());
            formData.append('_method', 'PUT');
        }

        $botaoEnviar.prop('disabled', true);

        $.ajax({
            type: 'POST',
            url: url,
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': $form.find('[name="_token"]').val()
            }
        }).done(function (response) {
            Swal.fire({
                icon: 'success',
                title: 'Sucesso!',
                text: response.message
            }).then(function () {
                window.location.assign($form.data('list-page-url'));
            });

            encerrarEdicao();
        }).fail(mostrarErro).always(function () {
            $botaoEnviar.prop('disabled', false);
        });
    });

    $botaoCancelar.on('click', encerrarEdicao);

    $('#imagem').on('change', function () {
        const arquivo = this.files[0];

        if (!arquivo) {
            if ($('#funcionario_id').val()) {
                const imagemOriginal = $form.data('original-image-url') || '';

                if (imagemOriginal) {
                    $preview.attr('src', imagemOriginal).show();
                } else {
                    $preview.attr('src', '').hide();
                }
            } else {
                $preview.attr('src', '').hide();
            }

            return;
        }

        if (arquivo.size > 200 * 1024 * 1024) {
            Swal.fire({
                icon: 'error',
                title: 'Imagem muito grande!',
                text: 'A imagem não pode ultrapassar 200 MB.'
            });

            $(this).val('');

            return;
        }

        const imagemAtual = $preview.attr('src') || '';

        if (imagemAtual.indexOf('blob:') === 0) {
            window.URL.revokeObjectURL(imagemAtual);
        }

        $preview.attr('src', window.URL.createObjectURL(arquivo)).show();
    });

    const funcionarioId = $form.data('edit-id');

    if (funcionarioId) {
        carregarFuncionario(funcionarioId);
    }
});
