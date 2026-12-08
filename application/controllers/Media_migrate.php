<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Media_migrate extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!is_cli()) {
            show_404();
        }
        $this->load->model('Media_model', 'media');
    }

    public function index()
    {
        $failed = 0;
        $migrated = 0;
        foreach (array('milestones', 'expenses') as $table) {
            if (!$this->db->field_exists('attachment', $table) || !$this->db->field_exists('media_id', $table)) {
                fwrite(STDERR, "Kolom migrasi tidak ditemukan pada ".$table.".\n");
                exit(1);
            }
            $rows = $this->db->select('id, attachment')->where('media_id', NULL)
                ->where('attachment IS NOT NULL', NULL, FALSE)->where('attachment !=', '')
                ->get($table)->result_array();
            foreach ($rows as $row) {
                if (!preg_match('/^[a-f0-9]{48}\.(?:jpg|png|pdf)$/D', $row['attachment'])) {
                    fwrite(STDERR, $table.' #'.$row['id'].": nama lampiran tidak valid.\n");
                    $failed++;
                    continue;
                }
                $directory = realpath(APPPATH.'uploads');
                $path = realpath(APPPATH.'uploads/'.$row['attachment']);
                if ($directory === FALSE || $path === FALSE || dirname($path) !== $directory) {
                    fwrite(STDERR, $table.' #'.$row['id'].": berkas lama tidak ditemukan atau tidak valid.\n");
                    $failed++;
                    continue;
                }
                try {
                    if (!$this->db->trans_begin()) {
                        throw new RuntimeException('Transaksi tidak dapat dimulai.');
                    }
                    $media_id = $this->media->store_file($path);
                    $saved = $this->db->where('id', $row['id'])->where('media_id', NULL)
                        ->update($table, array('media_id' => $media_id));
                    if (!$saved || $this->db->affected_rows() !== 1 || $this->db->trans_status() === FALSE) {
                        throw new RuntimeException('Referensi lampiran gagal disimpan.');
                    }
                    if (!$this->db->trans_commit()) {
                        throw new RuntimeException('Transaksi gagal diselesaikan.');
                    }
                    $migrated++;
                } catch (RuntimeException $e) {
                    $this->db->trans_rollback();
                    fwrite(STDERR, $table.' #'.$row['id'].': '.$e->getMessage()."\n");
                    $failed++;
                }
            }
        }
        echo 'Berhasil: '.$migrated.'; gagal: '.$failed.".\n";
        if ($failed) {
            exit(1);
        }
    }
}
