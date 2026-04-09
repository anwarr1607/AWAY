<?php
/**
 * INSTRUMEN MANUAL TESTING - Aplikasi Pembayaran SPP
 * UKK RPL 2022/2023
 * Jalankan: php tests/manual_test.php
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Auth.php';
require_once __DIR__ . '/../models/Siswa.php';
require_once __DIR__ . '/../models/Kelas.php';
require_once __DIR__ . '/../models/Pembayaran.php';

$auth       = new Auth();
$siswa      = new Siswa();
$kelas      = new Kelas();
$pembayaran = new Pembayaran();

$pass = 0; $fail = 0; $results = [];

function test(string $no, string $scenario, string $class, string $method, string $input, mixed $expected, mixed $actual): void {
    global $pass, $fail, $results;
    $ok = ($expected === $actual);
    $ok ? $pass++ : $fail++;
    $results[] = ['no'=>$no,'scenario'=>$scenario,'class'=>$class,'method'=>$method,
                  'input'=>$input,'expected'=>$expected,'actual'=>$actual,'status'=>$ok?'OK':'FAILED'];
}

// --- AUTH ---
$r = $auth->do_login('admin', 'password');
test('1','Login sukses admin','Auth','do_login','user:admin pass:password', true, $r !== false);

$r = $auth->do_login('adminx', 'password');
test('2','Username salah','Auth','do_login','user:adminx pass:password', false, $r !== false);

$r = $auth->do_login("' OR ''='", "' OR ''='");
test('3','SQL Injection login','Auth','do_login',"' OR ''=' / ' OR ''='", false, $r !== false);

$r = $auth->do_login('admin', 'wrongpass');
test('4','Password salah','Auth','do_login','user:admin pass:wrongpass', false, $r !== false);

$r = $auth->do_login_siswa('ahmad', 'password');
test('5','Login siswa sukses','Auth','do_login_siswa','user:ahmad pass:password', true, $r !== false);

$r = $auth->do_login_siswa('ahmad', 'salah');
test('6','Login siswa gagal','Auth','do_login_siswa','user:ahmad pass:salah', false, $r !== false);

// --- SISWA ---
$all = $siswa->findAll();
test('7','Ambil semua siswa','Siswa','findAll','', true, is_array($all) && count($all) > 0);

$s = $siswa->findById(1);
test('8','Cari siswa ID valid','Siswa','findById','id:1', true, $s !== false);

$s = $siswa->findById(99999);
test('9','Cari siswa ID tidak ada','Siswa','findById','id:99999', false, $s !== false);

$res = $siswa->search('Ahmad');
test('10','Search siswa','Siswa','search','keyword:Ahmad', true, is_array($res));

// --- KELAS ---
$all = $kelas->findAll();
test('11','Ambil semua kelas','Kelas','findAll','', true, is_array($all) && count($all) > 0);

// --- PEMBAYARAN ---
$cek = $pembayaran->cekSudahBayar(1, 6, 2023);
test('12','Cek belum bayar','Pembayaran','cekSudahBayar','id:1 bln:6 thn:2023', false, $cek);

$bayar = $pembayaran->bayar([
    'id_siswa'=>1,'id_petugas'=>1,'id_spp'=>1,
    'bulan'=>6,'tahun'=>2023,'nominal'=>150000,
    'tanggal_bayar'=>date('Y-m-d'),'keterangan'=>'Test',
]);
test('13','Bayar SPP baru','Pembayaran','bayar','id_siswa:1 bln:6', 'SUCCESS', $bayar['status']);

$bayar2 = $pembayaran->bayar([
    'id_siswa'=>1,'id_petugas'=>1,'id_spp'=>1,
    'bulan'=>6,'tahun'=>2023,'nominal'=>150000,
    'tanggal_bayar'=>date('Y-m-d'),'keterangan'=>'Duplikat',
]);
test('14','Bayar duplikat','Pembayaran','bayar','id_siswa:1 bln:6 (duplikat)', true, str_contains($bayar2['status'],'ERROR'));

$cek2 = $pembayaran->cekSudahBayar(1, 6, 2023);
test('15','Cek sudah bayar','Pembayaran','cekSudahBayar','id:1 bln:6 thn:2023', true, $cek2);

$hist = $pembayaran->findBySiswa(1);
test('16','History pembayaran','Pembayaran','findBySiswa','id_siswa:1', true, is_array($hist) && count($hist) > 0);

// --- OUTPUT ---
echo "\n" . str_repeat('=',110) . "\n";
echo "  INSTRUMEN MANUAL TESTING - Aplikasi Pembayaran SPP (UKK RPL 2022/2023)\n";
echo str_repeat('=',110) . "\n";
printf("%-4s %-32s %-12s %-22s %-28s %-10s %-10s %-8s\n",
    'No','Scenario','Class','Method','Input','Expected','Actual','Status');
echo str_repeat('-',110) . "\n";
foreach ($results as $r) {
    printf("%-4s %-32s %-12s %-22s %-28s %-10s %-10s %-8s\n",
        $r['no'], substr($r['scenario'],0,31), substr($r['class'],0,11),
        substr($r['method'],0,21), substr($r['input'],0,27),
        var_export($r['expected'],true), var_export($r['actual'],true), $r['status']);
}
echo str_repeat('-',110) . "\n";
echo "  HASIL: {$pass} PASSED | {$fail} FAILED | Total: ".($pass+$fail)."\n";
echo str_repeat('=',110) . "\n\n";

exit($fail > 0 ? 1 : 0);
