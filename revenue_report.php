<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

require_once('vendor/autoload.php');

$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

$result = mysqli_query($connect, "
    select 
        date_format(p.payment_date, '%Y-%m') as month,
        sum(p.amount) as total,
        count(p.payment_id) as count
    from payments p
    group by month
    order by month asc
");

$months = [];
$grand_total = 0;
$grand_count = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $months[] = $row;
    $grand_total += $row['total'];
    $grand_count += $row['count'];
}

mysqli_close($connect);

$html = '
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: dejavusans; }
    h1 { text-align: center; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #000; padding: 8px; text-align: left; }
    th { background-color: #eee; }
    .right { text-align: right; }
    .center { text-align: center; }
    .total { font-weight: bold; margin-top: 20px; }
    .grand-total { font-weight: bold; font-size: 14px; margin-top: 20px; text-align: center; }
</style>
</head>
<body>
    <h1>ОТЧЁТ О ВЫРУЧКЕ</h1>
    <p>Период: ' . date('d.m.Y') . '</p>';

if (empty($months)) {
    $html .= '<p>Нет данных о платежах</p>';
} else {
    $html .= '
    <table>
        <tr>
            <th>Месяц</th>
            <th class="right">Количество платежей</th>
            <th class="right">Выручка</th>
        </tr>';
    
    foreach ($months as $m) {
        $month_name = date('F Y', strtotime($m['month'] . '-01'));
        $month_name = str_replace(
            ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
            ['Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь', 'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'],
            $month_name
        );
        $html .= '
        <tr>
            <td>' . $month_name . '</td>
            <td class="right">' . $m['count'] . '</td>
            <td class="right">' . number_format($m['total'], 0, ',', ' ') . ' руб.</td>
        </tr>';
    }
    
    $html .= '
        <tr>
            <td><b>ОБЩАЯ ВЫРУЧКА:</b></td>
            <td class="right"><b>' . $grand_count . '</b></td>
            <td class="right"><b>' . number_format($grand_total, 0, ',', ' ') . ' руб.</b></td>
        </tr>
    </table>';
}

$html .= '
</body>
</html>';

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'default_font_size' => 12,
    'default_font' => 'dejavusans'
]);

$mpdf->WriteHTML($html);
$mpdf->Output('Отчёт_о_выручке.pdf', 'D');
exit;
?>