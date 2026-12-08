<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Media_model extends CI_Model
{
    public function from_upload($field, $images_only = FALSE)
    {
        if (!isset($_FILES[$field])) {
            return NULL;
        }
        $upload = $_FILES[$field];
        if (isset($upload['error']) && $upload['error'] === UPLOAD_ERR_NO_FILE) {
            return NULL;
        }
        if (!isset($upload['error'], $upload['tmp_name'], $upload['size'])
            || $upload['error'] !== UPLOAD_ERR_OK || $upload['size'] < 1
            || $upload['size'] > 2 * 1024 * 1024 || !is_uploaded_file($upload['tmp_name'])) {
            throw new RuntimeException('Berkas gagal diunggah atau melebihi 2 MB.');
        }
        return $this->store_file($upload['tmp_name'], $images_only);
    }

    public function store_file($path, $images_only = FALSE)
    {
        if (!is_file($path) || !is_readable($path)) {
            throw new RuntimeException('Berkas tidak ditemukan atau tidak dapat dibaca.');
        }
        $size = filesize($path);
        if ($size === FALSE || $size < 1 || $size > 2 * 1024 * 1024) {
            throw new RuntimeException('Ukuran berkas harus antara 1 byte dan 2 MB.');
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
        $extensions = array('image/jpeg' => 'jpg', 'image/png' => 'png', 'application/pdf' => 'pdf');
        if (!isset($extensions[$mime]) || ($images_only && $mime === 'application/pdf')
            || (strpos($mime, 'image/') === 0 && !getimagesize($path))) {
            throw new RuntimeException($images_only
                ? 'Bukti beban harus berupa gambar JPG atau PNG.'
                : 'Bukti harus berupa gambar JPG/PNG atau PDF.');
        }
        $data = file_get_contents($path);
        if ($data === FALSE || strlen($data) !== $size) {
            throw new RuntimeException('Berkas gagal dibaca.');
        }
        if (!$this->db->insert('media', array(
            'filename' => bin2hex(random_bytes(24)).'.'.$extensions[$mime],
            'mime_type' => $mime,
            'content' => $data
        ))) {
            log_message('error', 'Gagal menyimpan media ke database.');
            throw new RuntimeException('Berkas gagal disimpan ke database.');
        }
        return $this->db->insert_id();
    }

    public function delete($id)
    {
        if ($id) {
            $this->db->where('id', $id)->delete('media');
        }
    }

    public function find($id)
    {
        return $this->db->where('id', $id)->get('media')->row_array();
    }

    public function image_data_uri($id)
    {
        $media = $this->db->select('filename, mime_type, content')->where('id', $id)
            ->where_in('mime_type', array('image/jpeg', 'image/png'))->get('media')->row_array();
        if (!$media) {
            return NULL;
        }
        $extensions = array('image/jpeg' => 'jpg', 'image/png' => 'png');
        if (!preg_match('/^[a-f0-9]{48}\.'.preg_quote($extensions[$media['mime_type']], '/').'$/D', $media['filename'])) {
            log_message('error', 'Nama media gambar tidak valid: '.$id);
            return NULL;
        }
        $image = @getimagesizefromstring($media['content']);
        if (!$image || $image['mime'] !== $media['mime_type']) {
            log_message('error', 'Konten media gambar tidak valid: '.$id);
            return NULL;
        }
        // TCPDF butuh GD/Imagick untuk PNG transparan; tanpa itu lampiran cukup berupa tautan.
        if ($media['mime_type'] === 'image/png' && !extension_loaded('gd') && !extension_loaded('imagick')) {
            $colorType = ord(substr($media['content'], 25, 1));
            if ($colorType === 4 || $colorType === 6 || strpos($media['content'], 'tRNS') !== FALSE) {
                return NULL;
            }
        }
        return 'data:'.$media['mime_type'].';base64,'.base64_encode($media['content']);
    }
}
