<?php

require_once('tcpdf/tcpdf.php');

function generate_certificate($userId, $quizId) {

    $db = Database::connect();

    // Fetch user
    $stmt = $db->prepare("SELECT name FROM users WHERE id=?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();

    // Fetch quiz
    $stmt = $db->prepare("SELECT title FROM quizzes WHERE id=?");
    $stmt->execute([$quizId]);
    $quiz = $stmt->fetch();

    if (!$user || !$quiz) {
        die("Invalid Certificate Data");
    }

    $pdf = new TCPDF();
    $pdf->AddPage();

    $pdf->SetFont('helvetica', 'B', 26);
    $pdf->Cell(0, 20, 'CERTIFICATE OF COMPLETION', 0, 1, 'C');

    $pdf->SetFont('helvetica', '', 16);
    $pdf->Ln(10);
    $pdf->Cell(0, 10, 'This certifies that', 0, 1, 'C');

    $pdf->SetFont('helvetica', 'B', 20);
    $pdf->Cell(0, 15, $user['name'], 0, 1, 'C');

    $pdf->SetFont('helvetica', '', 16);
    $pdf->Cell(0, 10, 'has successfully completed the quiz', 0, 1, 'C');

    $pdf->SetFont('helvetica', 'B', 18);
    $pdf->Cell(0, 15, $quiz['title'], 0, 1, 'C');

    $pdf->Ln(10);
    $pdf->SetFont('helvetica', '', 12);
    $pdf->Cell(0, 10, 'Date: ' . date('d-m-Y'), 0, 1, 'C');

    // Save PDF
    $fileName = "certificates/certificate_{$userId}_{$quizId}.pdf";
    $pdf->Output($fileName, 'F');

    // Insert into database
    $stmt = $db->prepare("
        INSERT INTO certificates (user_id, quiz_id, certificate_path, issued_at)
        VALUES (?, ?, ?, NOW())
    ");
    $stmt->execute([$userId, $quizId, $fileName]);

    header("Location: $fileName");
    exit;
}
