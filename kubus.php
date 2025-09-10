<div class="kubus-container">
    <h2>Menghitung Volume Kubus</h2>
    <p>Masukkan panjang sisi kubus untuk menghitung volumenya</p>
</div>

<div class="kubus-form">
    <h3>Kalkulator Volume Kubus</h3>
    
    <?php
    $volume = '';
    $sisi = '';
    $error = '';
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['calculate'])) {
        $sisi = $_POST['sisi'];
        
        if (empty($sisi)) {
            $error = 'Silakan masukkan panjang sisi kubus!';
        } elseif (!is_numeric($sisi)) {
            $error = 'Panjang sisi harus berupa angka!';
        } elseif ($sisi <= 0) {
            $error = 'Panjang sisi harus lebih besar dari 0!';
        } else {
            $volume = pow($sisi, 3);
        }
    }
    ?>
    
    <form method="POST">
        <label for="sisi">Panjang Sisi Kubus (cm):</label>
        <input type="number" id="sisi" name="sisi" value="<?= htmlspecialchars($sisi) ?>" step="0.01" placeholder="Masukkan panjang sisi">
        
        <button type="submit" name="calculate">Hitung Volume</button>
    </form>
    
    <?php if ($error): ?>
        <div style="background: #ffebee; color: #c62828; padding: 10px; border-radius: 5px; margin-top: 10px;">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    
    <?php if ($volume !== ''): ?>
        <div class="result">
            <h4>Hasil Perhitungan:</h4>
            <p><strong>Panjang Sisi:</strong> <?= htmlspecialchars($sisi) ?> cm</p>
            <p><strong>Rumus:</strong> V = s³ = <?= htmlspecialchars($sisi) ?>³</p>
            <p><strong>Volume Kubus:</strong> <?= number_format($volume, 2) ?> cm³</p>
        </div>
    <?php endif; ?>
</div>

<div class="kubus-explanation">
    <h3>Penjelasan Rumus</h3>
    <p><strong>Volume Kubus = s³</strong></p>
    <p>Dimana:</p>
    <ul>
        <li><strong>s</strong> = panjang sisi kubus</li>
        <li><strong>V</strong> = volume kubus</li>
    </ul>
    
    <h4>Contoh Perhitungan:</h4>
    <p>Jika panjang sisi kubus = 5 cm, maka:</p>
    <p>Volume = 5³ = 5 × 5 × 5 = 125 cm³</p>
    
    <h4>Materi Aritmatika dan Perbandingan:</h4>
    <ul>
        <li>Kubus memiliki 6 sisi yang sama panjang</li>
        <li>Volume kubus berbanding lurus dengan pangkat tiga dari panjang sisinya</li>
        <li>Jika sisi diperbesar 2 kali, maka volume akan menjadi 8 kali lipat (2³ = 8)</li>
        <li>Perbandingan volume dua kubus = (s₁/s₂)³</li>
    </ul>
</div>