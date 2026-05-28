<!DOCTYPE html>
<html>
<head>

    <title>Secure Customer Feedback System</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial,sans-serif;
        }

        body{
            background:linear-gradient(to right,#141e30,#243b55);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:40px;
        }

        .container{
            width:550px;
            background:white;
            padding:35px;
            border-radius:15px;
            box-shadow:0 10px 30px rgba(0,0,0,0.3);
        }

        h1{
            text-align:center;
            margin-bottom:10px;
            color:#243b55;
        }

        .subtitle{
            text-align:center;
            color:gray;
            margin-bottom:25px;
        }

        .form-group{
            margin-bottom:20px;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:bold;
            color:#333;
        }

        input,
        textarea{
            width:100%;
            padding:12px;
            border:1px solid #ccc;
            border-radius:8px;
            font-size:15px;
        }

        textarea{
            resize:none;
            height:120px;
        }

        button{
            width:100%;
            padding:14px;
            border:none;
            background:#243b55;
            color:white;
            font-size:16px;
            border-radius:8px;
            cursor:pointer;
            transition:0.3s;
        }

        button:hover{
            background:#141e30;
        }

        .result{
            margin-top:30px;
            background:#f4f6f9;
            padding:20px;
            border-radius:10px;
            border-left:5px solid #243b55;
        }

        .result h3{
            margin-bottom:15px;
            color:#243b55;
        }

        .safe{
            color:green;
            font-weight:bold;
            margin-top:15px;
        }

    </style>

</head>
<body>

<div class="container">

    <h1>Customer Feedback Portal</h1>

    <p class="subtitle">
        Secure feedback submission system protected against CSRF and XSS attacks
    </p>

    <form method="post" action="/submit">

        <?= csrf_field() ?>

        <div class="form-group">

            <label>Full Name</label>

            <input type="text" name="fullname" placeholder="Enter your full name" required>

        </div>

        <div class="form-group">

            <label>Email Address</label>

            <input type="email" name="email" placeholder="Enter your email" required>

        </div>

        <div class="form-group">

            <label>Feedback Message</label>

            <textarea name="message" placeholder="Write your feedback here..." required></textarea>

        </div>

        <button type="submit">
            Submit Secure Feedback
        </button>

    </form>

    <?php if(isset($fullname)): ?>

        <div class="result">

            <h3>Submitted Feedback</h3>

            <p>
                <strong>Name:</strong>
                <?= esc($fullname) ?>
            </p>

            <br>

            <p>
                <strong>Email:</strong>
                <?= esc($email) ?>
            </p>

            <br>

            <p>
                <strong>Message:</strong>
                <?= esc($message) ?>
            </p>

            <p class="safe">
                Output safely escaped using esc()
            </p>

        </div>

    <?php endif; ?>

</div>

<script>

    window.onload = function(){

        const notification = document.createElement("div");

        notification.innerHTML = "CSRF Protection Enabled";

        notification.style.position = "fixed";
        notification.style.top = "20px";
        notification.style.right = "20px";
        notification.style.background = "#2e7d32";
        notification.style.color = "white";
        notification.style.padding = "15px 20px";
        notification.style.borderRadius = "8px";
        notification.style.boxShadow = "0 5px 15px rgba(0,0,0,0.2)";
        notification.style.fontWeight = "bold";
        notification.style.zIndex = "9999";

        document.body.appendChild(notification);

        setTimeout(() => {

            notification.remove();

        }, 3000);

    }

</script>

</body>
</html>