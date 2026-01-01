<?php
// ========================
// DATA PESERTA (contoh)
// ========================
$peserta = [
    ['username'=>'K3002100300018','nama'=>'Ardhika Simanjorang'],
    ['username'=>'K3002100300054','nama'=>'IRPAN'],
    ['username'=>'K3002100300089','nama'=>'GUSTIAWAN LESMANA'],
    ['username'=>'K3002100300125','nama'=>'Andrian Maulana'],
    ['username'=>'K3002100300152','nama'=>'Nuryani'],
    ['username'=>'K3002100300178','nama'=>'Dina Putri Fitriani'],
    ['username'=>'K3002100300205','nama'=>'LIDYA PUTRI LESTARI'],
    ['username'=>'K3002100300214','nama'=>'Raffa Ardian Putra'],
    ['username'=>'K3002100300223','nama'=>'AGIS OKTARI'],
    ['username'=>'K3002100300232','nama'=>'AMELIA PUTRI'],
    ['username'=>'K3002100300249','nama'=>'Hilyatul Umah'],
    ['username'=>'K3002100300258','nama'=>'OKTAFIA AYU LESTARI'],
    ['username'=>'K3002100300267','nama'=>'DEWI DUIYANTI'],
    ['username'=>'K3002100300267','nama'=>'DEWI DUIYANTI'],
    ['username'=>'K3002100300267','nama'=>'DEWI DUIYANTI'],
    ['username'=>'K3002100300267','nama'=>'DEWI DUIYANTI'],
    ['username'=>'K3002100300267','nama'=>'DEWI DUIYANTI'],
    ['username'=>'K3002100300267','nama'=>'DEWI DUIYANTI'],
    ['username'=>'K3002100300267','nama'=>'DEWI DUIYANTI'],
    ['username'=>'K3002100300267','nama'=>'DEWI DUIYANTI'],
    ['username'=>'K3002100300267','nama'=>'DEWI DUIYANTI'],
    ['username'=>'K3002100300267','nama'=>'DEWI DUIYANTI'],
    ['username'=>'K3002100300267','nama'=>'DEWI DUIYANTI'],
    ['username'=>'K3002100300267','nama'=>'DEWI DUIYANTI'],
    ['username'=>'K3002100300267','nama'=>'DEWI DUIYANTI'],
    ['username'=>'K3002100300267','nama'=>'DEWI DUIYANTI'],
    ['username'=>'K3002100300267','nama'=>'DEWI DUIYANTI'],
    ['username'=>'K3002100300267','nama'=>'DEWI DUIYANTI'],
    ['username'=>'K3002100300267','nama'=>'DEWI DUIYANTI'],
    ['username'=>'K3002100300267','nama'=>'DEWI DUIYANTI'],
    ['username'=>'K3002100300267','nama'=>'DEWI DUIYANTI'],
];

// ========================
// BATAS PESERTA PER HALAMAN
// ========================
$perPage = 20; // bisa diubah sesuai kebutuhan
$pages = array_chunk($peserta, $perPage);
$totalPeserta = count($peserta);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Hadir Peserta</title>
<style>
body { font-family:"Times New Roman", Times, serif; font-size:11px; }
table { border-collapse: collapse; width:100%; }
/* th, td { border:1px solid #000; padding:4px; } */
.center { text-align:center; }
.left { text-align:left; }
.right { text-align:right; }
.page { page-break-after: always; }
.signature { width:80px; display:inline-block; }

.data-siswa tr th, .data-siswa tr td{
    border: 1px solid #000;
    padding: 8px;
}

#keterangan-hadir tr td{
    border: 1px solid #000;
}
</style>
</head>
<body>

<?php foreach($pages as $pageNum => $pesertaPage): ?>
<div class="page">
    <!-- HEADER -->
    <table>
        <tr>
            <td width="100"><img src="logo.png" height="70"></td>
            <td class="center">
                <strong>DAFTAR HADIR PESERTA<br>
                TES KEMAMPUAN AKADEMIK SMK<br>
                TAHUN 2025</strong>
            </td>
            <td width="100"></td>
        </tr>
    </table>

    <!-- IDENTITAS -->
    <table style="margin-top:5px;">
        <tr>
            <td>SEKOLAH / MADRASAH</td><td>:</td><td>SMK PGRI NEGLASARI</td>
        </tr>
        <tr>
            <td>RUANG</td><td>:</td><td>KOTA TANGERANG</td>
        </tr>
        <tr>
            <td>MATA PELAJARAN</td><td>:</td><td>K30021003-AE8K / RUANGAN</td>
        </tr>
        <tr>
            <td>HARI / TANGGAL</td><td>:</td><td>Senin / 03 November 2025</td>
        </tr>
    </table>

    <!-- TABEL DAFTAR HADIR -->
    <table class="data-siswa" style="margin-top:10px; border: 1px solid #000;">
        <tr class="center">
            <th>No.</th>
            <th>Username</th>
            <th>Nama Peserta</th>
            <th>Tanda Tangan</th>
            <th>Keterangan</th>
        </tr>
        <?php 
        $no = $pageNum * $perPage + 1;
        foreach($pesertaPage as $p): 
            $align = ($no % 2 == 1) ? 'left' : 'right';
        ?>
        <tr>
            <td class="center"><?php echo $no; ?></td>
            <td class="center"><?php echo $p['username']; ?></td>
            <td><?php echo $p['nama']; ?></td>
            <td class="center">
                <span class="signature" style="float:<?php echo $align;?>;"><?php echo $no;?>.</span>
            </td>
            <td></td>
        </tr>
        <?php $no++; endforeach; ?>
    </table>

    <!-- KETERANGAN -->
    <p style="margin-top:5px;">
        <b>Keterangan :</b><br>
        1. Dibuat rangkap 3 (tiga), masing-masing untuk sekolah, kota/kab dan Provinsi.<br>
        2. Pengawas ruang menyilang nama peserta yang tidak hadir.<br>
        3. Daftar hadir untuk pusat di-upload melalui laman TKA.
    </p>

    <!-- REKAP & TANDA TANGAN -->
    <table style="margin-top:10px;">
        <tr>
            <td>
                <table id="keterangan-hadir" style="width: 100%;">
                    <tr><td>Jumlah Peserta yang Seharusnya Hadir</td><td>:</td><td><?php echo $totalPeserta; ?> peserta</td></tr>
                    <tr><td>Jumlah Peserta yang Tidak Hadir</td><td>:</td><td>_____ peserta</td></tr>
                    <tr><td>Jumlah Peserta Hadir</td><td>:</td><td>_____ peserta</td></tr>
                </table>
            </td>
            <!-- <td align="center" width="200">
                Proktor<br><br><br><br><br>(____________)<br>NIP. __________
            </td> -->
            <td align="center" width="200">
                Pengawas<br><br><br><br><br>(____________)<br>NIP. __________
            </td>
        </tr>
    </table>
</div>
<?php endforeach; ?>

</body>
</html>
