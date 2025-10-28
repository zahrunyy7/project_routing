<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>~TIKET INFO~</title>
    <style>
        /* Gaya Y2K Global */
        body {
            font-family: 'Courier New', Courier, monospace; /* Font ala komputer lama */
            background-color: #3f609e; /* Biru tua Y2K */
            color: #ffffff; /* Teks putih atau terang */
            text-align: center;
            padding: 20px;
        }

        .container {
            max-width: 500px;
            margin: 50px auto;
            background-color: #000080; /* Biru Navy / Biru gelap Windows */
            border: 4px solid #00ffff; /* Border Cyan/Icy Blue yang tebal dan mencolok */
            box-shadow: 8px 8px 0px 0px #000000; /* Shadow kaku ala jendela OS lama */
            padding: 30px;
        }

        /* Header */
        h1 {
            color: #00ffff; /* Judul Cyan terang */
            font-size: 2em;
            margin-bottom: 25px;
            border-bottom: 3px solid #00ffff;
            padding-bottom: 10px;
        }

        /* Detail Tiket */
        .detail-item {
            font-size: 1.3em;
            margin-bottom: 15px;
            text-shadow: 1px 1px 2px #000000;
        }

        .detail-item strong {
            color: #ff00ff; /* Aksen Magenta/Neon Pink */
            background-color: #000000;
            padding: 2px 5px;
            border: 1px dashed #00ffff;
        }

        /* Tombol Kembali */
        .btn-back {
            display: inline-block;
            background-color: #008080; /* Teal tua */
            color: #ffffff;
            border: 2px solid #00ffff;
            padding: 8px 15px;
            text-decoration: none;
            margin-top: 20px;
            font-size: 1em;
            text-transform: uppercase;
            box-shadow: 2px 2px 0px 0px #00ffff;
            transition: all 0.1s;
        }

        .btn-back:hover {
            background-color: #00ffff;
            color: #000080;
            box-shadow: 4px 4px 0px 0px #000000;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>[ TICKET.EXE ] </h1>
        
        <div class="detail-item">
            WISATA LOKASI: <strong>{{ $nama_tempat }}</strong>
        </div>
        <div class="detail-item">
            HARGA TIKET: <strong>Rp {{ number_format($harga_tiket, 0, ',', '.') }}</strong>
        </div>
        
        <p style="margin-top: 30px; font-size: 0.9em;">
            [ HARAP SIMPAN NOMOR TIKET INI. TERIMA KASIH ]
        </p>
        <a href="/" class="btn-back"> < KEMBALI KE BERANDA</a>
    </div>
</body>
</html>