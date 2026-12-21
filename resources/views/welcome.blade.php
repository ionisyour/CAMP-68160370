
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Workshop HTML Form</title>


    <link rel="icon" href="data:,">


    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>


        * {
            box-sizing: border-box;
        }

        html {
            color-scheme: light;
        }

        body {
            margin: 0;
            padding: 30px 20px;
            min-height: 100vh;

            font-family: 'Prompt', sans-serif;
            font-size: 14px;
            font-weight: 400;

            background-color: #EEE9E0;
            color: #45392E;


            display: flex;
            justify-content: center;
            align-items: center;
        }


        .container {
            width: 100%;
            max-width: 620px;
            padding: 32px;

            background-color: #FFFCF7;
            border: 1px solid #DCD1C3;
            border-radius: 12px;
        }

        h1 {
            margin: 0 0 6px;
            font-size: 28px;
            font-weight: 600;
            letter-spacing: -0.8px;
        }

        .subtitle {
            margin: 0 0 26px;
            font-size: 13px;
            font-weight: 300;
            color: #89796B;
        }


        .section-title {
            margin: 24px 0 16px;
            padding-bottom: 10px;

            font-size: 15px;
            font-weight: 500;

            border-bottom: 1px solid #E5DBCE;
        }


        .form-group {
            display: grid;
            grid-template-columns: 135px minmax(0, 1fr);
            align-items: center;
            gap: 12px;
            margin-bottom: 13px;
        }

        label {
            font-size: 13px;
            font-weight: 400;
        }


        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="file"],
        textarea,
        select {
            width: 100%;
            min-width: 0;
            padding: 10px 12px;

            font-family: inherit;
            font-size: 13px;
            font-weight: 300;

            color: #45392E;
            background-color: #FFFEFA;

            border: 1px solid #DCD1C3;
            border-radius: 5px;

            transition: 0.2s;
        }

        input::placeholder,
        textarea::placeholder {
            color: #A89B8E;
        }


        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #84654E;
            box-shadow: 0 0 0 3px rgba(132, 101, 78, 0.08);
        }

        textarea {
            resize: vertical;
            min-height: 85px;
        }



        .options {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            min-height: 32px;
        }

        .options label {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
        }

        input[type="radio"],
        input[type="checkbox"] {
            width: 15px;
            height: 15px;
            margin: 0;

            accent-color: #84654E;
            color-scheme: light;
            cursor: pointer;
        }


        input[type="file"] {
            padding: 7px;
        }

        input[type="file"]::file-selector-button {
            padding: 7px 12px;
            margin-right: 10px;

            font-family: inherit;
            font-size: 12px;

            color: #84654E;
            background-color: #EEE9E0;

            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        input[type="file"]::file-selector-button:hover {
            background-color: #E5DBCE;
        }


        .consent {
            display: flex;
            align-items: center;
            gap: 8px;

            margin: 25px 0;
            cursor: pointer;
        }


        .buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;

            padding-top: 18px;
            border-top: 1px solid #E5DBCE;
        }

        button {
            padding: 10px 26px;

            font-family: inherit;
            font-size: 13px;
            font-weight: 400;

            border-radius: 5px;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-reset {
            background-color: transparent;
            color: #84654E;
            border: 1px solid #DCD1C3;
        }

        .btn-reset:hover {
            background-color: #EEE9E0;
        }

        .btn-submit {
            background-color: #84654E;
            color: #FFFFFF;
            border: 1px solid #84654E;
        }

        .btn-submit:hover {
            background-color: #6D513D;
            border-color: #6D513D;
        }



        @media (max-width: 480px) {

            body {
                padding: 20px 12px;
            }

            .container {
                padding: 20px;
            }

            h1 {
                font-size: 22px;
            }

            .form-group {
                grid-template-columns: 100px minmax(0, 1fr);
                gap: 8px;
            }

            .options {
                gap: 10px;
            }

            .buttons button {
                flex: 1;
            }
        }

        @media (max-width: 360px) {

            .form-group {
                grid-template-columns: 1fr;
                gap: 6px;
            }
        }
    </style>
</head>

<body>

    <main class="container">


        <h1>Workshop HTML Form</h1>
        <p class="subtitle">แบบฟอร์มกรอกข้อมูลส่วนบุคคล</p>

        <form action="#" method="POST"
              enctype="multipart/form-data"
              onsubmit="event.preventDefault(); alert('ทดสอบส่งแบบฟอร์มสำเร็จ');">

            @csrf


            <h2 class="section-title">01 / ข้อมูลส่วนตัว</h2>


            <div class="form-group">
                <label for="firstname">ชื่อ</label>

                <input type="text"
                       id="firstname"
                       name="firstname"
                       placeholder="กรอกชื่อ"
                       required>
            </div>


            <div class="form-group">
                <label for="lastname">สกุล</label>

                <input type="text"
                       id="lastname"
                       name="lastname"
                       placeholder="กรอกนามสกุล"
                       required>
            </div>


            <div class="form-group">
                <label for="birthday">วัน/เดือน/ปีเกิด</label>

                <input type="date"
                       id="birthday"
                       name="birthday">
            </div>


            <div class="form-group">
                <label for="age">อายุ</label>

                <input type="number"
                       id="age"
                       name="age"
                       min="0"
                       placeholder="ระบุอายุ">
            </div>


            <div class="form-group">
                <label>เพศ</label>

                <div class="options">

                    <label>
                        <input type="radio"
                               name="gender"
                               value="male">
                        ชาย
                    </label>

                    <label>
                        <input type="radio"
                               name="gender"
                               value="female">
                        หญิง
                    </label>

                </div>
            </div>


            <div class="form-group">
                <label for="photo">รูป</label>

                <input type="file"
                       id="photo"
                       name="photo"
                       accept="image/*">
            </div>


            <div class="form-group">
                <label for="address">ที่อยู่</label>

                <textarea id="address"
                          name="address"
                          rows="3"
                          placeholder="กรอกที่อยู่"></textarea>
            </div>



            <h2 class="section-title">02 / ความสนใจ</h2>

            <!-- สีที่ชอบ -->
            <div class="form-group">
                <label for="color">สีที่ชอบ</label>

                <select id="color" name="color">
                    <option value="red">สีแดง</option>
                    <option value="blue">สีฟ้า</option>
                    <option value="green">สีเขียว</option>
                    <option value="yellow">สีเหลือง</option>
                    <option value="pink">สีชมพู</option>
                    <option value="purple">สีม่วง</option>
                    <option value="white">สีขาว</option>
                    <option value="black">สีดำ</option>
                    <option value="other">อื่น ๆ</option>
                </select>
            </div>


            <div class="form-group">
                <label>แนวเพลงที่ชอบ</label>

                <div class="options">

                    <label>
                        <input type="radio"
                               name="music"
                               value="folk">
                        เพื่อชีวิต
                    </label>

                    <label>
                        <input type="radio"
                               name="music"
                               value="country">
                        ลูกทุ่ง
                    </label>

                    <label>
                        <input type="radio"
                               name="music"
                               value="other">
                        อื่น ๆ
                    </label>

                </div>
            </div>


            <label class="consent">

                <input type="checkbox"
                       name="consent"
                       value="1"
                       required>

                ยินยอมให้เก็บข้อมูล

            </label>


            <div class="buttons">

                <button type="reset" class="btn-reset">
                    Reset
                </button>

                <button type="submit" class="btn-submit">
                    Submit
                </button>

            </div>

        </form>

    </main>

</body>

</html>
