<?php
/**
 * SERVICE — anggota + minat_anggota: validation, registration (transaction), listing.
 */

/* =========================================================
   Members (anggota) — Tugas 9 validation + Tugas 11 tables
   ========================================================= */

function getMemberTypeList()    { return ['Pelajar', 'Mahasiswa', 'Peneliti', 'Umum']; }
function getMemberPurposeList() { return ['Penelitian', 'Tugas sekolah atau kuliah', 'Penelusuran sejarah keluarga', 'Pembelajaran umum', 'Kebutuhan lain']; }

/** Server-side validation for the registration form. Returns [errors, cleanData]. */
function validateMemberForm(array $in) {
    $errors = [];
    $d = [
        'nama'             => trim((string) ($in['nama'] ?? '')),
        'email'            => trim((string) ($in['email'] ?? '')),
        'telepon'          => trim((string) ($in['telepon'] ?? '')),
        'tanggal_lahir'    => trim((string) ($in['tanggal_lahir'] ?? '')),
        'kategori_anggota' => trim((string) ($in['kategori_anggota'] ?? '')),
        'tujuan'           => trim((string) ($in['tujuan'] ?? '')),
        'minat'            => [],
    ];

    if (!preg_match('/^.{3,80}$/us', $d['nama'])) {
        $errors[] = 'Full name must be 3–80 characters.';
    }
    if (strlen($d['email']) > 100 || !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (!preg_match('/^\+?[0-9]{10,15}$/D', $d['telepon'])) {
        $errors[] = 'Phone number must be 10–15 digits (a leading + is allowed).';
    }
    $dt = DateTimeImmutable::createFromFormat('!Y-m-d', $d['tanggal_lahir']);
    if (!$dt || $dt->format('Y-m-d') !== $d['tanggal_lahir'] || $d['tanggal_lahir'] < '1900-01-01' || $d['tanggal_lahir'] > date('Y-m-d')) {
        $errors[] = 'Date of birth must be a valid date that is not in the future.';
    }
    if (!in_array($d['kategori_anggota'], getMemberTypeList(), true)) {
        $errors[] = 'Please choose a member type.';
    }
    if (!in_array($d['tujuan'], getMemberPurposeList(), true)) {
        $errors[] = 'Please choose a purpose of use.';
    }
    $minat = $in['minat'] ?? [];
    if (!is_array($minat)) {
        $errors[] = 'Collection interests are not valid.';
    } else {
        foreach ($minat as $m) {
            if (!is_string($m) || !in_array($m, getCategoryList(), true)) {
                $errors[] = 'One of the selected collection interests is not valid.';
                $d['minat'] = [];
                break;
            }
            $d['minat'][] = $m;
        }
        $d['minat'] = array_values(array_unique($d['minat']));
    }
    return [$errors, $d];
}

/** Insert anggota + minat_anggota in one transaction. Returns ['id' => int|null, 'error' => string|null]. */
function registerMember(array $d) {
    $pdo = getDbConnection();
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('INSERT INTO anggota (nama, email, telepon, tanggal_lahir, kategori_anggota, tujuan_penggunaan)
                               VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$d['nama'], $d['email'], $d['telepon'], $d['tanggal_lahir'], $d['kategori_anggota'], $d['tujuan']]);
        $id = (int) $pdo->lastInsertId();

        $link = $pdo->prepare('INSERT INTO minat_anggota (id_anggota, id_kategori)
                               SELECT ?, id_kategori FROM kategori WHERE nama_kategori = ?');
        foreach ($d['minat'] as $m) {
            $link->execute([$id, $m]);
        }
        $pdo->commit();
        return ['id' => $id, 'error' => null];
    } catch (PDOException $ex) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $dup = ($ex->getCode() === '23000' || $ex->getCode() === '23505');
        return ['id' => null, 'error' => $dup
            ? 'This email address is already registered.'
            : 'Registration could not be saved. Please try again later.'];
    }
}

/** Members with loan count and interests (admin). $keyword filters name/email. */
function fetchMembers($keyword = '') {
    $pdo = getDbConnection();
    $sql = 'SELECT a.id_anggota, a.nama, a.email, a.telepon, a.kategori_anggota, a.tujuan_penggunaan, a.tanggal_daftar,
                   COUNT(p.id_peminjaman) AS jumlah_pinjam
            FROM anggota a LEFT JOIN peminjaman p ON p.id_anggota = a.id_anggota';
    $bind = [];
    if ($keyword !== '') {
        $sql .= ' WHERE a.nama LIKE ? OR a.email LIKE ?';
        $bind = ['%' . $keyword . '%', '%' . $keyword . '%'];
    }
    $sql .= ' GROUP BY a.id_anggota, a.nama, a.email, a.telepon, a.kategori_anggota, a.tujuan_penggunaan, a.tanggal_daftar
              ORDER BY a.tanggal_daftar DESC, a.id_anggota DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($bind);
    $rows = $stmt->fetchAll();

    $interests = [];
    foreach ($pdo->query('SELECT m.id_anggota, kt.nama_kategori FROM minat_anggota m
                          JOIN kategori kt ON kt.id_kategori = m.id_kategori ORDER BY kt.nama_kategori')->fetchAll() as $r) {
        $interests[$r['id_anggota']][] = $r['nama_kategori'];
    }
    foreach ($rows as &$r) {
        $r['minat'] = $interests[$r['id_anggota']] ?? [];
    }
    unset($r);
    return $rows;
}

function countMembers() {
    return (int) getDbConnection()->query('SELECT COUNT(*) FROM anggota')->fetchColumn();
}

