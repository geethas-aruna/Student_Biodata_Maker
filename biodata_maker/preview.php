
<?php
function clean($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

$name      = clean($_POST['name'] ?? '');
$dob       = clean($_POST['dob'] ?? '');
$gender    = clean($_POST['gender'] ?? '');
$phone     = clean($_POST['phone'] ?? '');
$email     = clean($_POST['email'] ?? '');
$address   = clean($_POST['address'] ?? '');
$education = clean($_POST['education'] ?? '');
$hobbies   = clean($_POST['hobbies'] ?? '');
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bio-data Preview</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fce4ec;
            margin: 0;
            padding: 40px 15px;
        }

        .biodata-card {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 40px;
            border: 3px solid #e84393;
            border-radius: 15px;
            box-shadow: 0 0 15px #d8a4ba;
        }

        h1 {
            text-align: center;
            color: #d63384;
            margin-bottom: 30px;
            border-bottom: 2px solid #e84393;
            padding-bottom: 15px;
        }

        .details {
            width: 100%;
            border-collapse: collapse;
        }

        .details td {
            padding: 14px;
            border-bottom: 1px solid #f3c5d8;
            font-size: 17px;
        }

        .details td:first-child {
            font-weight: bold;
            color: #ad2768;
            width: 35%;
        }

        .buttons {
            text-align: center;
            margin-top: 30px;
        }

        button {
            background: #d63384;
            color: white;
            border: none;
            padding: 13px 25px;
            margin: 5px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #a61e60;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 15mm;
            }

            body {
                background: white;
                padding: 0;
            }

            .biodata-card {
                box-shadow: none;
                border: 2px solid #d63384;
                border-radius: 0;
                max-width: 100%;
                padding: 25px;
            }

            .buttons {
                display: none !important;
            }

            * {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>

<div class="biodata-card">

    <h1>STUDENT BIO-DATA</h1>

    <table class="details">

        <tr>
            <td>Full Name</td>
            <td><?php echo $name; ?></td>
        </tr>

        <tr>
            <td>Date of Birth</td>
            <td><?php echo $dob; ?></td>
        </tr>

        <tr>
            <td>Gender</td>
            <td><?php echo $gender; ?></td>
        </tr>

        <tr>
            <td>Phone</td>
            <td><?php echo $phone; ?></td>
        </tr>

        <tr>
            <td>Email</td>
            <td><?php echo $email; ?></td>
        </tr>

        <tr>
            <td>Address</td>
            <td><?php echo $address; ?></td>
        </tr>

        <tr>
            <td>Education</td>
            <td><?php echo $education; ?></td>
        </tr>

        <tr>
            <td>Hobbies</td>
            <td><?php echo $hobbies; ?></td>
        </tr>

    </table>

    <div class="buttons">

        <button onclick="window.print()">
            Print Bio-data
        </button>

        <button onclick="window.print()">
            Download PDF
        </button>

        <button onclick="history.back()">
            Back
        </button>

    </div>

</div>

</body>
</html>
