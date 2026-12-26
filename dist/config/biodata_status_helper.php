<?php
/**
 * Helper terpusat untuk menentukan status pengisian biodata terbaru karyawan.
 */
function get_biodata_status_info($data) {
    $npp = trim((string)($data['npp'] ?? ''));
    if ($npp === '19840001') {
        return ['label' => 'Dikecualikan', 'badge' => 'info', 'filled' => true];
    }

    $hasUpdatedFlag = !empty($data['biodata_updated']);
    $hasUpdatedAt = !empty($data['biodata_updated_at']);
    $hasNewFields = trim((string)($data['ukuran_kemeja'] ?? '')) !== ''
        && trim((string)($data['ukuran_sepatu'] ?? '')) !== '';

    if ($hasUpdatedFlag || $hasUpdatedAt || $hasNewFields) {
        return ['label' => 'Sudah Mengisi', 'badge' => 'success', 'filled' => true];
    }

    return ['label' => 'Belum Mengisi', 'badge' => 'warning', 'filled' => false];
}
?>
