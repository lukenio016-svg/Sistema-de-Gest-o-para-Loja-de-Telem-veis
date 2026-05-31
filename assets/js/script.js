$(document).ready(function () {
    // Inicializar DataTables
    $('.data-table').DataTable({
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/pt-PT.json'
        },
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Todos"]]
    });

    // Toggle sidebar mobile
    $('.toggle-sidebar').on('click', function () {
        $('.sidebar').toggleClass('show');
    });

    // Fechar sidebar ao clicar fora
    $(document).on('click', function (e) {
        if ($(window).width() <= 768) {
            if (!$(e.target).closest('.sidebar').length && !$(e.target).closest('.toggle-sidebar').length) {
                $('.sidebar').removeClass('show');
            }
        }
    });

    // Auto calcular total na venda
    calcularTotalVenda();

    $('#itens-venda').on('change', '.produto-select, .quantidade-input', function () {
        calcularTotalVenda();
    });

    $('#itens-venda').on('click', '.remover-item', function () {
        $(this).closest('.item-venda').remove();
        calcularTotalVenda();
    });

    $('#adicionar-item').on('click', function () {
        var index = $('.item-venda').length;
        var template = `
            <div class="item-venda row g-2 mb-2 align-items-end">
                <div class="col-md-5">
                    <select name="produto_id[]" class="form-select produto-select" required>
                        <option value="">Selecionar Produto</option>
                        ${$('#produtos-options').html()}
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" name="quantidade[]" class="form-control quantidade-input" min="1" value="1" required>
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control preco-exibido" readonly placeholder="Preço">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remover-item"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        `;
        $('#itens-venda').append(template);
    });

    // Atualizar preço ao selecionar produto
    $(document).on('change', '.produto-select', function () {
        var row = $(this).closest('.item-venda');
        var preco = $(this).find('option:selected').data('preco');
        row.find('.preco-exibido').val(preco ? preco : '');
        calcularTotalVenda();
    });

    // Excluir registros
    $('.btn-excluir').on('click', function (e) {
        e.preventDefault();
        var url = $(this).data('url');
        var mensagem = $(this).data('mensagem') || 'Tem certeza que deseja excluir?';

        Swal.fire({
            title: 'Confirmar Exclusão',
            text: mensagem,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sim, excluir!',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    });
});

function calcularTotalVenda() {
    var total = 0;
    $('.item-venda').each(function () {
        var select = $(this).find('.produto-select');
        var preco = parseFloat(select.find('option:selected').data('preco')) || 0;
        var qtd = parseInt($(this).find('.quantidade-input').val()) || 0;
        total += preco * qtd;
    });
    $('#total-venda').val(total.toFixed(2));
    $('#total-venda-exibir').text(new Intl.NumberFormat('pt-MZ', { style: 'currency', currency: 'MZN' }).format(total));
}

function imprimirRecibo() {
    var content = document.getElementById('recibo-content').innerHTML;
    var win = window.open('', '', 'width=400,height=600');
    win.document.write('<html><head><title>Recibo</title>');
    win.document.write('<style>body{font-family:monospace;font-size:12px;padding:20px;}.recibo-header{text-align:center;border-bottom:1px dashed #000;padding-bottom:10px;margin-bottom:10px;}.recibo-item{display:flex;justify-content:space-between;}.recibo-total{border-top:1px dashed #000;padding-top:10px;text-align:right;font-weight:bold;}</style>');
    win.document.write('</head><body>');
    win.document.write(content);
    win.document.write('</body></html>');
    win.document.close();
    win.print();
}
