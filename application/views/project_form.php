<div class="cm-card cm-form-page">
    <h1><?= $id ? 'Edit proyek' : 'Proyek baru' ?></h1>
    <p>Lengkapi informasi proyek, penanggung jawab, dan tahapan pekerjaan.</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= html_escape($error) ?></div><?php endif; ?>
    <?= form_open('projects/edit/'.$id, array('id' => 'project-form')) ?>
        <div class="cm-section-heading"><h2>Informasi proyek</h2><p>Isi data utama dan jadwal proyek.</p></div>
        <div class="cm-form-grid">
        <div class="form-group"><label for="name">Nama proyek</label><input id="name" name="name" class="form-control" maxlength="150" required value="<?= html_escape($project['name']) ?>"></div>
        <div class="form-group"><label for="client">Klien</label><select id="client" name="client_id" class="form-control" required>
            <option value="">Pilih klien</option>
            <?php foreach ($clients as $client): ?><option value="<?= (int) $client['id'] ?>" <?= (string) $project['client_id'] === (string) $client['id'] ? 'selected' : '' ?>><?= html_escape($client['name']) ?></option><?php endforeach; ?>
        </select></div>
        <div class="form-group"><label for="start">Tanggal mulai</label><input id="start" type="date" name="start_date" class="form-control" required value="<?= html_escape($project['start_date']) ?>"></div>
        <div class="form-group"><label for="target">Target selesai</label><input id="target" type="date" name="target_date" class="form-control" required value="<?= html_escape($project['target_date']) ?>"></div>
        <div class="form-group"><label for="status">Status</label><select id="status" name="status" class="form-control">
            <?php foreach (array('berjalan', 'selesai', 'dibatalkan') as $status): ?><option value="<?= $status ?>" <?= $project['status'] === $status ? 'selected' : '' ?>><?= ucfirst($status) ?></option><?php endforeach; ?>
        </select></div>
        <div class="form-group"><label for="deal">Nominal deal (Rp)</label><input id="deal" name="deal_amount" type="number" min="0" max="9999999999999.99" step="<?= $original_deal !== NULL && money_cents($original_deal) % 100 !== 0 ? 'any' : '1' ?>" class="form-control" data-money-field data-money-whole="1" data-money-original="<?= html_escape($original_deal === NULL ? '' : $original_deal) ?>" aria-describedby="deal-format" required value="<?= html_escape($project['deal_amount']) ?>"><span id="deal-format" class="help-block">Masukkan rupiah bulat, misalnya 1.000.000.<?= $original_deal !== NULL && money_cents($original_deal) % 100 !== 0 ? ' Nilai lama berdesimal boleh dipertahankan jika tidak diubah.' : '' ?></span></div>
        </div>
        <div class="cm-section-heading"><h2>Penanggung jawab</h2><p>Pilih satu atau lebih pegawai sebagai PIC proyek.</p></div>
        <?php $selected_pic_ids = array_map('strval', is_array($selected) ? $selected : array()); ?>
        <div class="cm-pic-picker">
            <div class="cm-pic-picker-heading">
                <label for="pic-search">Cari pegawai</label>
                <span><strong id="pic-count"><?= count($selected_pic_ids) ?></strong> dipilih</span>
            </div>
            <input id="pic-search" type="search" class="form-control" placeholder="Ketik nama pegawai..." autocomplete="off">
            <div class="cm-pic-list" role="group" aria-label="Pilih satu atau lebih pegawai sebagai penanggung jawab">
                <?php foreach ($employees as $employee): ?>
                    <label class="cm-pic-option" data-search="<?= html_escape(mb_strtolower($employee['name'])) ?>">
                        <input type="checkbox" name="pics[]" value="<?= (int) $employee['id'] ?>" <?= in_array((string) $employee['id'], $selected_pic_ids, TRUE) ? 'checked' : '' ?>>
                        <span class="cm-pic-check" aria-hidden="true"></span>
                        <span><?= html_escape($employee['name']) ?></span>
                    </label>
                <?php endforeach; ?>
                <?php if (!$employees): ?><p class="cm-pic-empty">Belum ada pegawai. Tambahkan pegawai terlebih dahulu di menu Pegawai.</p><?php endif; ?>
                <p class="cm-pic-no-results" hidden>Tidak ada pegawai yang cocok dengan pencarian.</p>
            </div>
            <p class="help-block">Klik nama untuk memilih beberapa PIC. Minimal satu pegawai harus dipilih.</p>
        </div>
        <div class="cm-section-heading"><h2>Tahapan proyek</h2><p>Bobot harus berjumlah 100%. Tahapan tersimpan tidak dapat dihapus agar riwayat tetap terjaga.</p></div>
        <div id="stages">
            <?php if (!$stages) $stages = array(array('id' => '', 'name' => '', 'weight' => '')); ?>
            <?php foreach ($stages as $stage): ?>
                <div class="stage-row">
                    <input type="hidden" name="stage_id[]" value="<?= html_escape($stage['id']) ?>">
                    <div class="form-group"><label>Nama tahapan <input name="stage_name[]" class="form-control" maxlength="150" required value="<?= html_escape($stage['name']) ?>"></label></div>
                    <div class="form-group"><label>Bobot (%) <input name="stage_weight[]" type="number" min="0.01" max="100" step="0.01" class="form-control weight" required value="<?= html_escape($stage['weight']) ?>"></label></div>
                    <?php if (!$stage['id']): ?><button type="button" class="btn btn-default remove-stage">Hapus</button><?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="cm-weight-summary"><strong>Total bobot: <span id="weight-total">0%</span></strong><button type="button" class="btn btn-default" id="add-stage">Tambah tahapan</button></div>
        <div class="cm-actions cm-form-actions"><button class="btn btn-primary" type="submit">Simpan proyek</button><a class="btn btn-default" href="<?= site_url('dashboard') ?>">Batal</a></div>
    <?= form_close() ?>
</div>
<template id="stage-template">
    <div class="stage-row">
        <input type="hidden" name="stage_id[]" value="">
        <div class="form-group"><label>Nama tahapan <input name="stage_name[]" class="form-control" maxlength="150" required></label></div>
        <div class="form-group"><label>Bobot (%) <input name="stage_weight[]" type="number" min="0.01" max="100" step="0.01" class="form-control weight" required></label></div>
        <button type="button" class="btn btn-default remove-stage">Hapus</button>
    </div>
</template>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var stages = document.getElementById('stages');
    function total() {
        var sum = 0;
        stages.querySelectorAll('.weight').forEach(function (input) { sum += Math.round((Number(input.value) || 0) * 100); });
        document.getElementById('weight-total').textContent = (sum / 100).toFixed(2) + '%';
        return sum;
    }
    document.getElementById('add-stage').addEventListener('click', function () {
        stages.appendChild(document.getElementById('stage-template').content.cloneNode(true)); total();
    });
    stages.addEventListener('click', function (event) {
        if (event.target.classList.contains('remove-stage')) { event.target.closest('.stage-row').remove(); total(); }
    });
    stages.addEventListener('input', total);
    document.getElementById('project-form').addEventListener('submit', function (event) {
        if (total() !== 10000) { event.preventDefault(); alert('Total bobot harus 100%.'); }
        if (picBoxes.length && !picBoxes.some(function (box) { return box.checked; })) {
            event.preventDefault();
            picSearch.value = '';
            updatePics();
            picBoxes[0].setCustomValidity('Pilih setidaknya satu pegawai sebagai PIC.');
            picBoxes[0].reportValidity();
        }
    });
    var picList = document.querySelector('.cm-pic-list');
    var picSearch = document.getElementById('pic-search');
    if (picList && picSearch) {
        var picBoxes = Array.prototype.slice.call(picList.querySelectorAll('input[name="pics[]"]'));
        var picCount = document.getElementById('pic-count');
        var noResults = picList.querySelector('.cm-pic-no-results');
        function updatePics() {
            var selectedCount = picBoxes.filter(function (box) { return box.checked; }).length;
            picCount.textContent = selectedCount;
            if (picBoxes.length) picBoxes[0].setCustomValidity('');
            var visibleCount = 0;
            var query = picSearch.value.trim().toLocaleLowerCase();
            picList.querySelectorAll('.cm-pic-option').forEach(function (option) {
                var visible = option.getAttribute('data-search').indexOf(query) !== -1;
                option.hidden = !visible;
                if (visible) visibleCount++;
            });
            noResults.hidden = !query || visibleCount > 0;
        }
        picBoxes.forEach(function (box) { box.addEventListener('change', updatePics); });
        picSearch.addEventListener('input', updatePics);
        updatePics();
    }
    var start = document.getElementById('start'), target = document.getElementById('target');
    function checkDates() {
        target.setCustomValidity(start.value && target.value && target.value < start.value ? 'Target tidak boleh sebelum tanggal mulai.' : '');
    }
    start.addEventListener('change', checkDates);
    target.addEventListener('change', checkDates);
    total();
});
</script>
