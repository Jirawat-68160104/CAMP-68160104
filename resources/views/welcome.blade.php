<!DOCTYPE html>
<html>
<head>
    <title>Workshop #HTML-FORM</title>
    <meta charset="UTF-8">
</head>
<body>
    <h1>Workshop #HTML-FORM</h1>
    <link rel="stylesheet" href="assets/mystyle.css">
    <table>
        <tr>
            <td class="col">
                ชื่อ
            </td>
            <td><input type="text" rows="1" cols="30"></input></td>
        </tr>
        <tr>
            <td class="col">
                สกุล
            </td>
            <td><input type="text" rows="1" cols="30"></input></td>
        </tr>
        <tr>
            <td class="col">
                วัน/เดือน/ปีเกิด
            </td>
            <td><input type="date" id="birthday" name="birthday"></td>
        </tr>
        <tr>
            <td class="col">
                อายุ
            </td>
            <td><input type="text" id="age" name="age"></td>
        </tr>
        <tr>
            <td class="col">
                เพศ
            </td>
            <td>
                <input type="radio" id="male" name="gender" value="male">
                <label for="male">ชาย</label>
                <input type="radio" id="female" name="gender" value="female">
                <label for="female">หญิง</label>
            </td>
        </tr>
        <tr>
            <td class="col">
                รูป
            </td>
            <td>
                <input type="file" id="picture" name="filename">
            </td>
        </tr>
        <tr>
            <td class="col">
                ที่อยู่
            </td>
            <td>
                <textarea rows="5" cols="30"></textarea>
            </td>
        </tr>
        <tr>
            <td class="col">
                สีที่ชอบ
            </td>
            <td>
                <select name="color">
                    <option value="red">สีแดง</option>
                    <option value="green">สีเขียว</option>
                    <option value="blue">สีน้ำเงิน</option>
                    <option value="yellow">สีเหลือง</option>
                    <option value="black">สีดำ</option>
                    <option value="white">สีขาว</option>
                </select>
            </td>
        </tr>
        <tr>
            <td class="col">
                แนวเพลงที่ชอบ
            </td>
            <td>
               <input type="radio" id="Luk Thung" name="Luk Thung" value="Luk Thung">
                <label for="Luk Thung">ลูกทุ่ง</label>
                <input type="radio" id="For Life" name="For Life" value="For Life">
                <label for="For Life">เพื่อชีวิต</label>
                <input type="radio" id="Other" name="Other" value="Other">
                <label for="Other">อื่นๆ</label>
            </td>
        </tr>
        <tr>
            <td>
                <input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                <label for="vehicle1">ยินยอมให้เก็บข้อมูล</label>
            </td>
        </tr>
        <tr>
            <td>
                <input type="reset" value="Reset">
            </td>
            <td>
                <input type="submit" value="Submit">
            </td>
    </tr>
    </table>
</body>
</html>
