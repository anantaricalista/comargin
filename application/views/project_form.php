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
        <div class="form-group"><label for="deal">Nominal deal (Rp)</label><input id="deal" name="deal_amount" type="number" min="0" max="9999999999999.99" step="0.01" class="form-control" required value="<?= html_escape($project['deal_amount']) ?>"></div>
        </div>
        <div class="cm-section-heading"><h2>Penanggung jawab</h2><p>Pilih satu atau lebih pegawai sebagai PIC proyek.</p></div>
        <div class="form-group"><label for="pics">Penanggung jawab (pilih satu atau lebih)</label><select id="pics" name="pics[]" class="form-control" multiple required>
            <?php foreach ($employees as $employee): ?><option value="<?= (int) $employee['id'] ?>" <?= in_array((string) $employee['id'], array_map('strval', is_array($selected) ? $selected : array()), TRUE) ? 'selected' : '' ?>><?= html_escape($employee['name']) ?></option><?php endforeach; ?>
        </select></div>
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
    });
    var start = document.getElementById('start'), target = document.getElementById('target');
    function checkDates() {
        target.setCustomValidity(start.value && target.value && target.value < start.value ? 'Target tidak boleh sebelum tanggal mulai.' : '');
    }
    start.addEventListener('change', checkDates);
    target.addEventListener('change', checkDates);
    total();
});
</script>
