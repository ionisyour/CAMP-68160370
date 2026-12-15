<!DOCTYPE html>
<html>

<head>
    <title>Workshop#HTML-FORM</title>
    <link rel="stylesheet" href="css/mycss.css">
</head>

<body>
    <style>
        h1 {
            color: hsl(170, 74%, 55%);
        }
    </style>
    <form action="#" method="get">
        <table>
            <thead>
                <tr>
                    <th colspan="2">
                        <h1 style="color: hsl(170, 74%, 55%);">Workshop#HTML-FORM</h1>
                    </th>
                </tr>
            </thead>
            <tr>
                <td>ชื่อ</td>
                <td>
                    <input type="text" name="fname" />
                </td>
            </tr>
            <tr>
                <td>สกุล</td>
                <td>
                    <input type="text" name="lname" />
                </td>
            </tr>
            <tr>
                <td> วัน/เดือน/ปีเกิด</td>
                <td>
                    <input type="date" name="birthday" />
                </td>
            </tr>
            <tr>
                <td>อายุ</td>
                <td>
                    <input type="number" name="age" />
                </td>
            </tr>
            <tr>
                <td>เพศ</td>
                <td>
                    <input type="radio" name="gender" value="male" /> ชาย
                    <input type="radio" name="gender" value="female" /> หญิง
                </td>
            </tr>


        </table>

    </form>

    <body>


</html>
