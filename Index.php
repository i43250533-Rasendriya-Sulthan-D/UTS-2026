<?php
interface CetakLaporan {
    public function hitungIPK();
}

abstract class User {
    protected $nama;
    protected $id;
    public function __construct($nama, $id) {
        $this->nama = $nama;
        $this->id = $id;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIAKAD MINI 🎓 - Politeknik Negeri Jember</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="sidebar">
        <div class="brand-box mb-5">
            <h3 class="mb-0">SIAKAD <span style="color:var(--primary)">MINI 🎓</span></h3>
            <small class="d-block mt-1">Politeknik Negeri Jember</small>
        </div>
        
        <nav class="nav flex-column">
            <a class="nav-link active" onclick="nav('khs', this)">📊 Hasil Studi (KHS)</a>
            <a class="nav-link" onclick="nav('mhs', this)">👤 Data Mahasiswa</a>
            <a class="nav-link" onclick="nav('mk', this)">📚 Mata Kuliah</a>
            <a class="nav-link" onclick="nav('nilai', this)">✍️ Input Nilai</a>
        </nav>
    </div>

    <div class="main-wrapper">
        
        <div id="khs" class="tab-content">
            <div class="card-custom">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">E-KHS BISNIS DIGITAL</h4>
                    <div id="containerUnduh" class="d-none no-print">
                        <button class="btn btn-outline-primary fw-bold" onclick="window.print()">📥 Unduh KHS (PDF)</button>
                    </div>
                </div>

                <div class="row mb-4 p-3 rounded" style="background: rgba(255,255,255,0.03);">
                    <div class="col-6">
                        <small class="text-muted d-block">Nama Mahasiswa:</small>
                        <b id="outNama" class="text-white">---</b>
                        <small class="text-muted d-block mt-2">NIM:</small>
                        <span id="outNim" class="text-info fw-bold">---</span>
                    </div>
                    <div class="col-6 text-end">
                        <small class="text-muted d-block">IPK KUMULATIF</small>
                        <h1 id="dispIPK" class="fw-bold text-success-bright">0.00</h1>
                    </div>
                </div>

                <table class="khs-table">
                    <thead>
                        <tr>
                            <th>Mata Kuliah</th>
                            <th class="text-center">SKS</th>
                            <th class="text-center">Nilai</th>
                            <th class="text-center">Bobot</th>
                        </tr>
                    </thead>
                    <tbody id="tabelBody"></tbody>
                </table>
            </div>
        </div>

        <div id="mhs" class="tab-content d-none">
            <div class="card-custom">
                <h4 class="fw-bold mb-4">Manajemen Mahasiswa</h4>
                <div class="row g-3">
                    <div class="col-md-6"><input type="text" id="m_nama" class="form-control" placeholder="Nama Lengkap"></div>
                    <div class="col-md-6"><input type="text" id="m_nim" class="form-control" placeholder="NIM"></div>
                    <button class="btn btn-proses mt-3" onclick="saveProfil()">Simpan Profil</button>
                </div>
            </div>
        </div>

        <div id="mk" class="tab-content d-none">
            <div class="card-custom" style="max-width: 500px;">
                <h4 class="fw-bold mb-4">Tambah Mata Kuliah</h4>
                <input type="text" id="mk_n" class="form-control mb-3" placeholder="Nama MK">
                <input type="number" id="mk_s" class="form-control mb-4" placeholder="SKS">
                <button class="btn btn-proses" onclick="addMK()">Simpan Mata Kuliah</button>
            </div>
        </div>

        <div id="nilai" class="tab-content d-none">
            <div class="card-custom" style="max-width: 500px;">
                <h4 class="fw-bold mb-4">Input Nilai Akademik</h4>
                <select id="selMK" class="form-select mb-3"></select>
                <input type="number" id="v_skor" class="form-control mb-4" placeholder="Skor (0-100)">
                <button class="btn btn-proses" onclick="pushNilai()">Kirim ke KHS</button>
            </div>
        </div>

    </div>

    <script>
        let listNilai = [];
        let masterMK = [];

        function nav(id, el) {
            document.querySelectorAll('.tab-content').forEach(t => t.classList.add('d-none'));
            document.querySelectorAll('.nav-link').forEach(n => n.classList.remove('active'));
            document.getElementById(id).classList.remove('d-none');
            el.classList.add('active');
        }

        function saveProfil() {
            document.getElementById('outNama').innerText = document.getElementById('m_nama').value;
            document.getElementById('outNim').innerText = document.getElementById('m_nim').value;
            alert('Profil Diperbarui!');
            nav('khs', document.querySelector('.nav-link'));
        }

        function addMK() {
            const n = document.getElementById('mk_n').value;
            const s = document.getElementById('mk_s').value;
            masterMK.push({nama: n, sks: parseInt(s)});
            
            let opt = document.createElement('option');
            opt.value = masterMK.length - 1;
            opt.text = n;
            document.getElementById('selMK').add(opt);
            alert('MK Tersimpan!');
        }
        
        function getBobot(s) {
            if (s >= 80) return {h: 'A', b: 4.0};
            if (s >= 70) return {h: 'B', b: 3.0};
            if (s >= 60) return {h: 'C', b: 2.0};
            if (s >= 50) return {h: 'D', b: 1.0};
            return {h: 'E', b: 0.0};
        }

        function pushNilai() {
            const idx = document.getElementById('selMK').value;
            const skor = document.getElementById('v_skor').value;
            const mk = masterMK[idx];
            const res = getBobot(skor);

            listNilai.push({nama: mk.nama, sks: mk.sks, huruf: res.h, bobot: res.b});
            renderKHS();
            alert('Nilai Masuk!');
        }

        function renderKHS() {
            const body = document.getElementById('tabelBody');
            const btnPdf = document.getElementById('containerUnduh');
            body.innerHTML = '';
            let tSKS = 0, tPoin = 0;

            if (listNilai.length > 0) btnPdf.classList.remove('d-none');

            listNilai.forEach(n => {
                tSKS += n.sks;
                tPoin += (n.bobot * n.sks);
                body.innerHTML += `
                    <tr>
                        <td class="text-white fw-bold">${n.nama}</td>
                        <td class="col-sks">${n.sks}</td>
                        <td class="text-center"><span class="badge bg-primary">${n.huruf}</span></td>
                        <td class="col-bobot text-success-bright">${n.bobot.toFixed(1)}</td>
                    </tr>`;
            });

            document.getElementById('dispIPK').innerText = tSKS > 0 ? (tPoin / tSKS).toFixed(2) : "0.00";
        }
    </script>
</body>
</html>