<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

require_once('vendor/autoload.php');

$connect = mysqli_connect('localhost', 'root', '', 'accounting');

if (!$connect) {
    die("ошибка подключения: " . mysqli_connect_error());
}

$check = mysqli_query($connect, "select count(*) from products");
$count = mysqli_fetch_row($check);

if ($count[0] == 0) {
    die("в таблице products нет данных! добавьте товары в БД");
}

$result = mysqli_query($connect, "select * from products order by name_product");

$products = [];
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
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
</style>
</head>
<body>
    <h1>ПРАЙС-ЛИСТ</h1>
    <p>Дата: ' . date('d.m.Y') . '</p>
    <table>
        <tr>
            <th>№</th>
            <th>Наименование</th>
            <th>Цена</th>
            <th>Единица измерения</th>
        </tr>';

$i = 1;
foreach ($products as $p) {
    $html .= '
        <tr>
            <td class="center">' . $i . '</td>
            <td>' . $p['name_product'] . '</td>
            <td class="right">' . number_format($p['price'], 0, ',', ' ') . ' руб.</td>
            <td>' . $p['unit'] . '</td>
        </tr>';
    $i++;
}

$html .= '
    </table>
    <p class="total">Всего наименований: ' . count($products) . '</p>
</body>
</html>';

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'default_font_size' => 12,
    'default_font' => 'dejavusans'
]);

$mpdf->WriteHTML($html);
$mpdf->Output('Прайс_лист.pdf', 'D');
exit;
?>