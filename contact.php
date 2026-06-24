<?php
// Handle form submission
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = htmlspecialchars(trim($_POST['nama'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $pesan = htmlspecialchars(trim($_POST['pesan'] ?? ''));

    if (empty($nama) || empty($email) || empty($pesan)) {
        $error = 'Semua kolom wajib diisi!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid!';
    } else {
        // Di sini bisa ditambahkan kode kirim email: mail() atau PHPMailer
        $success = "Terima kasih, <strong>$nama</strong>! Pesan Anda telah kami terima. Kami akan menghubungi Anda melalui email <strong>$email</strong> dalam 1x24 jam.";
    }
}

include 'header.php';
?>

<!-- PAGE HEADER -->
<section class="page-hero">
    <div class="page-hero-bg">
        <div class="hero-shape shape1"></div>
        <div class="hero-shape shape2"></div>
    </div>
    <div class="page-hero-content">
        <span class="section-eyebrow">Kami Siap Membantu</span>
        <h1>Hubungi <span class="gradient-text">Kami</span></h1>
        <p>Konsultasikan kebutuhan teknologi bisnis Anda bersama kami</p>
    </div>
</section>

<!-- CONTACT SECTION -->
<section class="contact-section">
    <div class="container">
        <div class="contact-grid">

            <!-- INFO KONTAK -->
            <div class="contact-info reveal">
                <h3>Informasi Kontak</h3>
                <p>Jangan ragu untuk menghubungi kami. Tim kami siap menjawab pertanyaan Anda.</p>

                <div class="info-items">
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <strong>Alamat</strong>
                            <p>Jl. jalan tut-tut <br>Aceh,meulaboh,kaway XVI</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                        <div>
                            <strong>Nomor Telepon</strong>
                            <p>+62 812 6579 3981</p>
                            <p>+62 812 6359 3981(WhatsApp)</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-envelope"></i></div>
                        <div>
                            <strong>Email</strong>
                            <p>info@rynfdllh.__</p>
                            <p>support@rynfd.__</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-clock"></i></div>
                        <div>
                            <strong>Jam Operasional</strong>
                            <p>Senin – Jumat: 08.00 – 17.00 WIB</p>
                            <p>Sabtu: 09.00 – 13.00 WIB</p>
                        </div>
                    </div>
                </div>

                <div class="contact-social">
                    <a href="#" class="social-btn"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                    <a href="#" class="social-btn"><i class="fab fa-instagram"></i> Instagram</a>
                    <a href="#" class="social-btn"><i class="fab fa-linkedin"></i> LinkedIn</a>
                </div>
            </div>

            <!-- FORM KONTAK -->
            <div class="contact-form-wrap reveal">
                <h3>Kirim Pesan</h3>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <?= $success ?>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="contact.php" class="contact-form">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap <span class="required">*</span></label>
                        <div class="input-wrap">
                            <i class="fas fa-user"></i>
                            <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap Anda"
                                   value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat Email <span class="required">*</span></label>
                        <div class="input-wrap">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="email" name="email" placeholder="contoh@email.com"
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="pesan">Pesan <span class="required">*</span></label>
                        <div class="input-wrap textarea-wrap">
                            <i class="fas fa-comment-alt"></i>
                            <textarea id="pesan" name="pesan" rows="5"
                                      placeholder="Tulis pesan atau pertanyaan Anda di sini..." required><?= htmlspecialchars($_POST['pesan'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full">
                        <i class="fas fa-paper-plane"></i> Kirim Pesan
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
