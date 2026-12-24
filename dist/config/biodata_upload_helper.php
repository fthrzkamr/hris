<?php
/**
 * Upload helper untuk dokumen biodata karyawan (KTP & KK).
 * Menyimpan file ke folder uploads/biodata/.
 */
function upload_biodata_doc($fileInputName, $prefix, $npp, $required = false) {
    if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] === UPLOAD_ERR_NO_FILE) {
        if ($required) {
            return ['ok' => false, 'filename' => '', 'error' => 'File ' . strtoupper($prefix) . ' wajib diupload.'];
        }
        return ['ok' => true, 'filename' => '', 'error' => ''];
    }

    $file = $_FILES[$fileInputName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'filename' => '', 'error' => 'Gagal mengupload file ' . strtoupper($prefix) . ' (kode error: ' . $file['error'] . ').'];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'pdf'];
    if (!in_array($ext, $allowed, true)) {
        return ['ok' => false, 'filename' => '', 'error' => 'Format file ' . strtoupper($prefix) . ' harus JPG, JPEG, PNG, atau PDF.'];
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        return ['ok' => false, 'filename' => '', 'error' => 'Ukuran file ' . strtoupper($prefix) . ' maksimal 5 MB.'];
    }

    $dir = __DIR__ . '/../../uploads/biodata';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $safeNpp = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)$npp);
    $filename = $prefix . '_' . $safeNpp . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
    $target = $dir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        return ['ok' => false, 'filename' => '', 'error' => 'Gagal menyimpan file ' . strtoupper($prefix) . ' ke server.'];
    }

    return ['ok' => true, 'filename' => $filename, 'error' => ''];
}
?>
