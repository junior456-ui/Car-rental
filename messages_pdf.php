<?php
require 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;

$pdo = new PDO("mysql:host=localhost;dbname=car_rental;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$sql = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
$messages = $sql->fetchAll(PDO::FETCH_ASSOC);

$html = '<h1 style="text-align:center;">Feedback des Clients</h1>';
$html .= '<table border="1" cellpadding="5" cellspacing="0" width="100%" style="border-collapse: collapse;">';
$html .= '<tr style="background:#007bff; color:white;">
            <th>Nom</th>
            <th>Téléphone</th>
            <th>Adresse</th>
            <th>Message</th>
            <th>Date & Heure</th>
          </tr>';
foreach ($messages as $message){
    $html .= '<tr>
                <td>'.htmlspecialchars($message['client_name']).'</td>
                <td>'.htmlspecialchars($message['phone']).'</td>
                <td>'.htmlspecialchars($message['address']).'</td>
                <td>'.nl2br(htmlspecialchars($message['message'])).'</td>
                <td>'.$message['created_at'].'</td>
              </tr>';
}
$html .= '</table>';

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("feedback_clients.pdf", ["Attachment" => false]);
exit;
