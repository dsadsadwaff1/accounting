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
        e.employee_id,
        e.name_emp,
        e.position,
        e.hire_date,
        c.contract_id,
        c.contract_number,
        c.total_amount,
        cnt.name_contr
    from employees e
    left join contracts c on e.employee_id = c.employee_id
    left join contractors cnt on c.contractor_id = cnt.contractor_id
    order by e.name_emp, c.contract_number
");

$employees = [];
while ($row = mysqli_fetch_assoc($result)) {
    $emp_id = $row['employee_id'];
    if (!isset($employees[$emp_id])) {
        $employees[$emp_id] = [
            'name_emp' => $row['name_emp'],
            'position' => $row['position'],
            'hire_date' => $row['hire_date'],
            'contracts' => [],
            'total' => 0
        ];
    }
    if ($row['contract_number']) {
        $employees[$emp_id]['contracts'][] = [
            'contract_number' => $row['contract_number'],
            'name_contr' => $row['name_contr'],
            'total_amount' => $row['total_amount']
        ];
        $employees[$emp_id]['total'] += $row['total_amount'];
    }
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
    h2 { margin-top: 20px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #000; padding: 6px; text-align: left; }
    th { background-color: #eee; }
    .right { text-align: right; }
    .center { text-align: center; }
    .employee-name { font-weight: bold; margin-top: 15px; }
    .grand-total { font-weight: bold; font-size: 14px; margin-top: 20px; text-align: center; }
</style>
</head>
<body>
    <h1>ВЫПИСКА ПО СОТРУДНИКАМ</h1>
    <p>Дата: ' . date('d.m.Y') . '</p>';

$grand_total = 0;

foreach ($employees as $emp_id => $emp) {
    $html .= '
    <div class="employee-name">Сотрудник: ' . $emp['name_emp'] . '</div>
    <p>Должность: ' . $emp['position'] . ' | Дата приёма: ' . $emp['hire_date'] . '</p>';
    
    if (empty($emp['contracts'])) {
        $html .= '<p>Нет договоров</p>';
    } else {
        $html .= '
        <table>
            <tr>
                <th>№ договора</th>
                <th>Контрагент</th>
                <th class="right">Сумма</th>
            </tr>';
        
        foreach ($emp['contracts'] as $c) {
            $html .= '
            <tr>
                <td>' . $c['contract_number'] . '</td>
                <td>' . $c['name_contr'] . '</td>
                <td class="right">' . number_format($c['total_amount'], 0, ',', ' ') . ' руб.</td>
            </tr>';
        }
        
        $html .= '
            <tr>
                <td colspan="2"><b>ИТОГО ПО СОТРУДНИКУ:</b></td>
                <td class="right"><b>' . number_format($emp['total'], 0, ',', ' ') . ' руб.</b></td>
            </tr>
        </table>';
    }
    
    $grand_total += $emp['total'];
    $html .= '<br>';
}

$html .= '
    <div class="grand-total">ОБЩАЯ СУММА ПО ВСЕМ СОТРУДНИКАМ: ' . number_format($grand_total, 0, ',', ' ') . ' руб.</div>
</body>
</html>';

$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'default_font_size' => 12,
    'default_font' => 'dejavusans'
]);

$mpdf->WriteHTML($html);
$mpdf->Output('Выписка_по_сотрудникам.pdf', 'D');
exit;
?>