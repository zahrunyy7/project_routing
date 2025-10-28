<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>-- WELCOME Y2K --</title>
    <style>
        /* Gaya Y2K Global */
        body {
            font-family: 'Arial Black', Gadget, sans-serif; /* Font tebal ala Y2K */
            background-color: #000080; /* Biru Navy / Biru Gelap utama */
            color: #ffffff;
            text-align: center;
            padding: 10px;
        }

        .terminal {
            max-width: 800px;
            margin: 30px auto;
            background-color: #c0c0c0; /* Abu-abu terang ala Windows 98/2000 */
            border: 3px solid #000000;
            box-shadow: 5px 5px 0px 0px #000000;
            padding: 20px;
            text-align: left;
            color: #000000;
        }

        /* Header Jendela */
        .window-header {
            background-color: #000080;
            color: #ffffff;
            padding: 5px;
            margin: -20px -20px 20px -20px;
            font-size: 1.1em;
            border-bottom: 3px solid #000000;
            display: flex;
            justify-content: space-between;
        }

        .window-header span {
            font-weight: bold;
        }

        .window-header .controls {
            background-color: #c0c0c0;
            color: #000000;
            padding: 0 5px;
            border: 2px outset #ffffff;
            font-family: sans-serif;
            cursor: pointer;
        }
        
        h2 {
            color: #ff00ff; /* Magenta/Neon Pink */
            border-bottom: 2px dashed #000000;
            padding-bottom: 5px;
            margin-bottom: 15px;
            font-size: 1.5em;
        }

        /* Instruksi */
        .instruction-box {
            background-color: #eeeeee;
            border: 2px solid #000000;
            padding: 10px;
            margin-bottom: 20px;
        }

        code {
            color: #000080;
            background-color: #ffc0cb; /* Pink Pastel/Bubblegum */
            padding: 2px 5px;
            border: 1px solid #000000;
            font-family: 'Courier New', Courier, monospace;
            font-weight: bold;
        }

        /* Daftar Contoh Dibuat Kaku dan Blok */
        .example-list {
            list-style: none;
            padding: 0;
            display: grid; /* Menggunakan Grid untuk tata letak matriks/blok */
            grid-template-columns: 1fr 1fr; /* 2 kolom per baris */
            gap: 15px; /* Jarak antar tombol */
        }

        .example-list li {
            background-color: #ffffff;
            padding: 0; /* Padding dipindahkan ke link */
            border: 1px solid #000000;
            display: flex;
            flex-direction: column; /* Konten di dalam li disusun vertikal */
            box-shadow: 3px 3px 0px 0px #000000; /* Menambah kesan 3D kaku */
        }

        .info-text {
            padding: 8px 10px;
            background-color: #e0e0e0; /* Sedikit abu-abu untuk teks */
            font-size: 0.9em;
            font-weight: bold;
            text-align: center;
        }
        
        /* Tombol Aksi Penuh Blok */
        a.action-link {
            background-color: #00ffff; /* Cyan */
            color: #000080;
            border: none; /* Menghilangkan border pada link karena sudah ada di li */
            padding: 10px;
            text-decoration: none;
            font-weight: bold;
            font-family: 'Courier New', Courier, monospace;
            text-transform: uppercase;
            width: 100%; /* Tombol memenuhi seluruh lebar li */
            box-sizing: border-box;
            border-top: 2px solid #000000; /* Garis pemisah kaku */
            display: block;
            transition: background-color 0.1s;
        }

        a.action-link:hover {
            background-color: #ff00ff; /* Magenta saat hover */
            color: #000000;
        }
    </style>
</head>
<body>
    <div class="terminal">
        <div class="window-header">
            <span>🌐 TICKET-LAUNCHER.HTM</span>
            <div class="controls">[ X ]</div>
        </div>

        <h2>>> PILIH TUJUAN (BLOK AKSI)</h2>
        <ul class="example-list">
            <li>
                <div class="info-text">[01] Pantai Kuta :: Rp 15.000</div>
                <a href="/tiket/Pantai-Kuta/15000" class="action-link">TELEPORT NOW >></a>
            </li>
            <li>
                <div class="info-text">[02] Nusa Dua :: Rp 50.000</div>
                <a href="/tiket/Nusa-Dua/50000" class="action-link">TELEPORT NOW >></a>
            </li>
            <li>
                <div class="info-text">[03] Pantai Diamond :: Rp 35.000</div>
                <a href="/tiket/Pantai-Diamond/35000" class="action-link">TELEPORT NOW >></a>
            </li>
            <li>
                <div class="info-text">[04] Broken Beach :: Rp 40.000</div>
                <a href="/tiket/Broken-Beach/40000" class="action-link">TELEPORT NOW >></a>
            </li>
        </ul>

        <div style="margin-top: 30px; border-top: 1px dashed #000000; padding-top: 10px; font-size: 0.8em;">
            [ 2000-2001 &copy; LARAVEL DEMO - ALL RIGHTS RESERVED ]
        </div>
    </div>
</body>
</html>