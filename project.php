
<?php  
session_start(); 

if (!isset($_SESSION['siswa'])) $_SESSION['siswa'] = [];

if (isset($_POST['simpan'])) {
    $nama = htmlspecialchars($_POST['nama']);
    $mtk = (int) $_POST['mtk'];
    $indo = (int) $_POST['indo'];
    $ipa = (int) $_POST['ipa'];
    $total = $mtk + $indo + $ipa;
    $rata = $total / 3;

    $_SESSION['siswa'][] = compact('nama', 'mtk', 'indo', 'ipa', 'total', 'rata');

    header("Location: project.php");
    exit;
}
$siswa = $_SESSION['siswa'];
$tertinggi = 0;
$terendah = 100;
$totalKelas = 0;
$lulus = 0;

foreach ($siswa as $d) {
    $totalKelas += $d['rata']; 
    $tertinggi = max($tertinggi, $d['rata']); 
    $terendah = min($terendah, $d['rata']); 
    if ($d['rata'] >= 70) $lulus++; 
}

$rataKelas = count($siswa) ? $totalKelas / count($siswa) : 0;

if (count($siswa) == 0) $terendah = 0;

$detail = $siswa[(int)($_GET['detail'] ?? -1)] ?? null;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"> 
    <title>Pengelolaan Nilai Siswa</title> 
    <style>
        body { font-family: Arial; background: #eee; margin: 25px; } 
        .box { background: white; padding: 15px; margin-bottom: 15px; } 
        input { padding: 7px; margin: 5px; } 
        button { padding: 8px; background: blue; color: white; } 
        table { width: 100%; border-collapse: collapse; } 
        th, td { border: 1px solid gray; padding: 8px; text-align: center; } 
        th { background: lightblue; } 
        .lulus { color: green; } 
        .tidak { color: red; } 
    </style>
</head>
<body>

<h2 align="center">Aplikasi Pengelolaan Nilai Siswa</h2> 

<div class="box"> 
    <h3>Tambah Data Siswa</h3> 
    <form method="POST"> 
        Nama: <input name="nama" required> 
        Matematika: <input type="number" name="mtk" min="0" max="100" required> 
        Bahasa: <input type="number" name="indo" min="0" max="100" required> 
        IPA: <input type="number" name="ipa" min="0" max="100" required> 
        <button name="simpan">Simpan</button> 
    </form>
</div>

<div class="box"> 
    <h3>Ringkasan Nilai</h3> 
    Nilai Tertinggi: <?= $tertinggi ?><br> 
    Nilai Terendah: <?= $terendah ?><br> 
    Rata-rata Kelas: <?= number_format($rataKelas, 2) ?><br> 
    Jumlah Siswa Lulus: <?= $lulus ?> 
</div>

<div class="box"> 
    <h3>Daftar Nilai Siswa</h3> 
    <table> 
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Matematika</th>
            <th>Bahasa</th>
            <th>IPA</th>
            <th>Total</th>
            <th>Rata-rata</th>
            <th>Status</th>
            <th>Detail</th>
        </tr> 

        <?php foreach ($siswa as $i => $d): ?> 
        <tr> 
            <td><?= $i + 1 ?></td> 
            <td><?= $d['nama'] ?></td> 
            <td><?= $d['mtk'] ?></td> 
            <td><?= $d['indo'] ?? 0 ?></td> 
            <td><?= $d['ipa'] ?></td> >
            <td><?= $d['total'] ?></td> 
            <td><?= number_format($d['rata'], 2) ?></td> 
            <td><?= $d['rata'] >= 70 ? 'Lulus' : 'Tidak Lulus' ?></td> 
            <td><a href="?detail=<?= $i ?>">Detail</a></td> 
        </tr> 
        <?php endforeach; ?> 

        <?php if (!$siswa): ?> 
        <tr><td colspan="9">Belum ada data siswa.</td></tr> 
        <?php endif; ?> 
    </table> 
</div>

<!-- detail -->
<?php if ($detail): ?>
<div class="box">
    <h3>Detail Nilai Siswa</h3>

    <table>
        <tr>
            <th>Nama Siswa</th>
            <th>Matematika</th>
            <th>Bahasa Indonesia</th>
            <th>IPA</th>
            <th>Total</th>
            <th>Rata-rata</th>
            <th>Status</th>
        </tr>

        <tr>
            <td><?= $detail['nama'] ?></td>
            <td><?= $detail['mtk'] ?></td>
            <td><?= $detail['indo'] ?? 0 ?></td>
            <td><?= $detail['ipa'] ?></td>
            <td><?= $detail['total'] ?></td>
            <td><?= number_format($detail['rata'], 2) ?></td>
            <td>
                <?= $detail['rata'] >= 70 ? 'Lulus' : 'Tidak Lulus' ?>
            </td>
        </tr>
    </table>

    <br>
    <a href="project.php">Kembali</a>
</div>
<?php endif; ?>
</body>
</html>
