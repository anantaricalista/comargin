</main>
<footer class="cb-footer">Co-Margin <span>&middot; Monitoring proyek dan laba kotor</span></footer>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap.min.js"></script>
<script src="<?= base_url('assets/js/cobalance-layout.js') ?>"></script>
<?php if ($this->router->fetch_class() === 'projects' && in_array($this->router->fetch_method(), array('edit', 'detail', 'edit_expense'), TRUE)): ?>
<script src="<?= base_url('assets/vendor/autonumeric/autoNumeric.min.js') ?>"></script>
<?php $this->load->view('template/money_input'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('input[data-money-field]').forEach(function (input) {
        MoneyInput.init(input, input.value);
    });
    document.querySelectorAll('form').forEach(function (form) {
        var inputs = form.querySelectorAll('input[data-money-field]');
        if (!inputs.length) return;
        form.addEventListener('submit', function (event) {
            if (event.defaultPrevented) return;
            inputs.forEach(function (input) { input.value = MoneyInput.value(input); });
        });
    });
});
</script>
<?php endif; ?>
<script>
$(function () {
    $('.datatable').DataTable({
        language: {
            emptyTable: 'Belum ada data.',
            zeroRecords: 'Tidak ada data yang cocok.',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
            infoEmpty: 'Menampilkan 0 data',
            infoFiltered: '(disaring dari _MAX_ data)',
            lengthMenu: 'Tampilkan _MENU_ data',
            search: 'Cari:',
            paginate: { first: 'Pertama', last: 'Terakhir', next: 'Berikutnya', previous: 'Sebelumnya' }
        }
    });
});
</script>
</body>
</html>
