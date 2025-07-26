<?php
// Konfigurasi email tujuan
$receiving_email_address = 'ppnurulasna@gmail.com';

header('Content-Type: application/json');
$response = ["success" => false, "message" => ""];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response["message"] = "Metode tidak diizinkan.";
    echo json_encode($response);
    exit;
}

// Validasi dan sanitasi input
$name    = isset($_POST['name'])    ? htmlspecialchars(trim($_POST['name']))    : '';
$email   = isset($_POST['email'])   ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
$subject = isset($_POST['subject']) ? htmlspecialchars(trim($_POST['subject'])) : '';
if (empty($subject)) {
    $subject = 'Pesan Kontak';
}
$message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';

if (empty($name) || empty($email) || empty($message)) {
    $response["message"] = "Nama, email, dan pesan wajib diisi.";
    echo json_encode($response);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response["message"] = "Format email tidak valid.";
    echo json_encode($response);
    exit;
}

// Compose email
$email_subject = "[Nurul Asna] Pesan dari $name: $subject";
$email_body = "Nama: $name\nEmail: $email\n\nPesan:\n$message";

// Kirim email menggunakan PHPMailer via Composer
require_once __DIR__ . '/../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

try {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'ppnurulasna@gmail.com'; // Ganti dengan email Gmail Anda
    $mail->Password = 'ynydzbzjyuwdihnr'; // Ganti dengan App Password Gmail, bukan password biasa
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->setFrom('ppnurulasna@gmail.com', 'Form Kontak Nurul Asna');
    $mail->addReplyTo($email, $name);
    $mail->addAddress($receiving_email_address);
    $mail->Subject = $email_subject;
    $mail->Body = $email_body;
    $mail->isHTML(false);
    
    $mail->send();
    // Kirim notifikasi otomatis ke user (auto-reply)
    try {
        $autoReply = new PHPMailer(true);
        $autoReply->isSMTP();
        $autoReply->Host = 'smtp.gmail.com';
        $autoReply->SMTPAuth = true;
        $autoReply->Username = 'ppnurulasna@gmail.com';
        $autoReply->Password = 'ynydzbzjyuwdihnr';
        $autoReply->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $autoReply->Port = 587;
        $autoReply->setFrom('ppnurulasna@gmail.com', 'Pondok Pesantren Nurul Asna');
        $autoReply->addAddress($email, $name);
        $autoReply->addReplyTo('ppnurulasna@gmail.com', 'Admin Nurul Asna');
        $autoReply->Subject = 'Terima kasih telah menghubungi Pondok Pesantren Nurul Asna';
        $autoReply->Body = "Assalamu'alaikum, $name.\n\nTerima kasih telah menghubungi Pondok Pesantren Nurul Asna. Pesan Anda telah kami terima dan akan segera kami respon.\n\nSalam hormat,\nAdmin Nurul Asna";
        $autoReply->isHTML(false);
        $autoReply->send();
    } catch (Exception $ex) {
        // Gagal kirim auto-reply, tapi abaikan agar tidak mengganggu proses utama
    }
    $response["success"] = true;
    $response["message"] = "Pesan berhasil dikirim.";
} catch (Exception $e) {
    $response["message"] = "Gagal mengirim email: {$mail->ErrorInfo}";
}
echo json_encode($response);
exit;