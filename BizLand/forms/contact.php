<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = strip_tags(trim($_POST["name"]));
  $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
  $subject = strip_tags(trim($_POST["subject"]));
  $message = trim($_POST["message"]);

  if ( empty($name) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL) ) {
    http_response_code(400);
    echo "Form belum lengkap.";
    exit;
  }

  $to = "belafirzty@gmail.com";
  $subject = "Pesan dari Website: $subject";
  $body = "Nama: $name\nEmail: $email\n\nPesan:\n$message\n";
  $headers = "From: $name <$email>";

  if (mail($to, $subject, $body, $headers)) {
    echo "OK"; // HARUS pakai "OK" supaya JS-nya anggap sukses
  } else {
    http_response_code(500);
    echo "Gagal mengirim pesan.";
  }
} else {
  http_response_code(403);
  echo "Permintaan tidak valid.";
}
?>