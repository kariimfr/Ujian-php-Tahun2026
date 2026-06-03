<?php

class User
{
    public $nama;
    protected $noHP;

    public function __construct($nama, $noHP)
    {
        $this->nama = $nama;
        $this->noHP = $noHP;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function getStatus()
    {
        return "User";
    }
}

class Pelanggan extends User
{
    private $poin = 0;

    public function tambahPoin($jumlah)
    {
        $this->poin += $jumlah;
    }

    public function getPoin()
    {
        return $this->poin;
    }

    public function getStatus()
    {
        return "Pelanggan";
    }
}

class Layanan
{
    public $jenisLayanan;
    public $tarif;

    public function __construct($jenisLayanan)
    {
        $this->jenisLayanan = $jenisLayanan;

        if ($jenisLayanan == "GR") {
            $this->tarif = 2500;
        } elseif ($jenisLayanan == "GP") {
            $this->tarif = 3000;
        } elseif ($jenisLayanan == "Gocar") {
            $this->tarif = 4500;
        } elseif ($jenisLayanan == "GocarXL") {
            $this->tarif = 6000;
        } elseif ($jenisLayanan == "GoFood") {
            $this->tarif = 2000;
        } else {
            $this->tarif = 0;
        }
    }

    public function getTarif()
    {
        return $this->tarif;
    }
}

class Voucher
{
    protected $kodeVoucher;

    public function __construct($kodeVoucher)
    {
        $this->kodeVoucher = $kodeVoucher;
    }

    public function getHitungDiskon()
    {
        if ($this->kodeVoucher == "HEMAT10") {
            return 10;
        } elseif ($this->kodeVoucher == "HEMAT20") {
            return 20;
        } elseif ($this->kodeVoucher == "HEMAT30") {
            return 30;
        }

        return 0;
    }
}

class Pembayaran
{

    public function getMetode()
    {
        return "";
    }
}

class EWallet extends Pembayaran
{
    public function getMetode()
    {
        return "EWallet";
    }

    public function biayaAdmin()
    {
        return 1000;
    }
}

class TransferBank extends Pembayaran
{
    public function getMetode()
    {
        return "Transfer Bank";
    }

    public function biayaAdmin()
    {
        return 2500;
    }
}

class Cash extends Pembayaran
{
    public function getMetode()
    {
        return "Cash";
    }

    public function biayaAdmin()
    {
        return 0;
    }
}

class Transaksi
{
    private static $totalTransaksi = 0;

    private $pelanggan;
    private $noHP;
    private $layanan;
    private $pembayaran;
    private $voucher;
    private $jarakTempuh;

    public function __construct(
        $pelanggan,
        $noHP,
        $layanan,
        $pembayaran,
        $voucher,
        $jarakTempuh
    ) {

        if (empty($pelanggan->getNama())) {
            echo "Nama tidak boleh kosong";
        }

        if (strlen($noHP) < 10) {
            echo "No HP minimal 10 digit";
            return;
        }


        if ($jarakTempuh <= 0) {
            echo "Jarak harus lebih dari 0 km";
        }

        $this->pelanggan = $pelanggan;
        $this->noHP = $noHP;
        $this->layanan = $layanan;
        $this->pembayaran = $pembayaran;
        $this->voucher = $voucher;
        $this->jarakTempuh = $jarakTempuh;

        self::$totalTransaksi++;
    }

    public function hitungSubTotal()
    {
        return $this->jarakTempuh * $this->layanan->getTarif();
    }

    public function hitungDiskonVoucher()
    {
        return $this->voucher->getHitungDiskon();
    }

    public function hitungTotal()
    {
        $subtotal = $this->hitungSubTotal();
        $diskonVoucher = $subtotal * ($this->hitungDiskonVoucher() / 100);

        return $subtotal - $diskonVoucher;
    }

    public static function getTotalTransaksi()
    {
        return self::$totalTransaksi;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Layanan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: linear-gradient( #59cde9, #2848aa);
            padding: 50px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            max-width: 500px;
            width: 100%;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2);
        }


        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: px;
            font-weight: bold;
            color: #555;
        }

        input,
        select {
            width: 100%;
            height: 40px;
            border: 1px solid #016eb6;
            border-radius: 6px;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            background: #23a1f5;
            color: white;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #0183da;
        }

        .result {
            margin-top: 25px;
            padding: 20px;
            background: #b0daff;
            border-left: 5px solid #0099ff;
            border-radius: 6px;
        }

        .result p {
            margin: 8px 0;
        }
    </style>

</head>

<body>

    <div class="container">

        <h2>Form Pemesanan Layanan</h2>

        <form method="POST">

            <div class="form-group">
                <label>Nama Pelanggan</label>
                <input type="text" name="nama" required>
            </div>

            <div class="form-group">
                <label>No HP</label>
                <input type="text" name="nohp" required>
            </div>

            <div class="form-group">
                <label>Jenis Layanan</label>
                <select name="layanan" required>
                    <option value="GR">GR</option>
                    <option value="GP">GP</option>
                    <option value="Gocar">Gocar</option>
                    <option value="GocarXL">GocarXL</option>
                    <option value="GoFood">GoFood</option>
                </select>
            </div>

            <div class="form-group">
                <label>Kode Voucher</label>
                <select name="voucher">
                    <option value="">Tanpa Voucher</option>
                    <option value="HEMAT10">HEMAT10</option>
                    <option value="HEMAT20">HEMAT20</option>
                    <option value="HEMAT30">HEMAT30</option>
                </select>
            </div>

            <div class="form-group">
                <label>Metode Pembayaran</label>
                <select name="saldo">
                    <option value="EWallet">EWallet</option>
                    <option value="TransferBank">Transfer Bank</option>
                    <option value="Cash">Cash</option>
                </select>
            </div>

            <div class="form-group">
                <label>Jarak Tempuh (Km)</label>
                <input type="number" step="0.1" name="jarak" required>
            </div>

            <button type="submit" name="proses">Proses Transaksi</button>

        </form>


        <?php



        if (isset($_POST['proses'])) {

            $nama = $_POST['nama'];
            $nohp = $_POST['nohp'];
            $jenisLayanan = $_POST['layanan'];
            $kodeVoucher = $_POST['voucher'];
            $metodePembayaran = $_POST['saldo'];
            $jarak = (float)$_POST['jarak'];

            $pelanggan = new Pelanggan($nama, $nohp);
            $layanan = new Layanan($jenisLayanan);
            $voucher = new Voucher($kodeVoucher);

            if ($metodePembayaran == "EWallet") {
                $pembayaran = new EWallet();
            } elseif ($metodePembayaran == "TransferBank") {
                $pembayaran = new TransferBank();
            } else {
                $pembayaran = new Cash();
            }

            $transaksi = new Transaksi(
                $pelanggan,
                $nohp,
                $layanan,
                $pembayaran,
                $voucher,
                $jarak
            );


            $subtotal = $transaksi->hitungSubTotal();
            $diskon = $voucher->getHitungDiskon();
            $totalBayar = $transaksi->hitungTotal();

            $poin = floor($totalBayar / 10000);
            $pelanggan->tambahPoin($poin);

            echo "<div class='result'>";

            echo "<h3>Hasil Transaksi</h3>";
            echo "<p><b>Nama :</b> {$pelanggan->getNama()}</p>";
            echo "<p><b>Status :</b> {$pelanggan->getStatus()}</p>";
            echo "<p><b>No HP :</b> {$nohp}</p>";
            echo "<p><b>Jenis Layanan :</b> {$jenisLayanan}</p>";
            echo "<p><b>Tarif per Km :</b> Rp " . number_format($layanan->getTarif(), 0, ',', '.') . "</p>";
            echo "<p><b>Jarak :</b> {$jarak} Km</p>";
            echo "<p><b>Voucher :</b> " . ($kodeVoucher == "" ? "Tidak Ada" : $kodeVoucher) . "</p>";
            echo "<p><b>Diskon :</b> {$diskon}</p>";
            echo "<p><b>Subtotal :</b> Rp " . number_format($subtotal, 0, ',', '.') . "</p>";
            echo "<p><b>Total Bayar :</b> Rp " . number_format($totalBayar, 0, ',', '.') . "</p>";
            echo "<p><b>Total Poin :</b> {$pelanggan->getPoin()}</p>";
            echo "<p><b>Total Transaksi :</b> " . Transaksi::getTotalTransaksi() . "</p>";
            echo "<p><b>Metode Pembayaran :</b> " . $pembayaran->getMetode() . "</p>";
            echo "<p><b>Biaya Admin :</b> Rp " . number_format($pembayaran->biayaAdmin(), 0, ',', '.') . "</p>";

            echo "</div>";
        }
        ?>
    </div>

</body>

</html>