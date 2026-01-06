<?php
$info = [
    'Name'    => 'Ram Bahadur',
    'Address' => 'Lalitpur',
    'Email'   => 'info@ram.com',
    'Phone'   => 98454545,
    'Website' => 'www.ram.com'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Display Array in Table</title>
    <style>
        table {
            border-collapse: collapse;
            width: 50%;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th {
            width: 30%;
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h2>User Information</h2>
<table>
    <?php foreach ($info as $key => $value) { ?>
        <tr>
            <th><?php echo $key; ?></th>
            <td><?php echo $value; ?></td>
        </tr>
    <?php } ?>
</table>

</body>
</html>
