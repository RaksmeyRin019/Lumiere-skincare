
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Secure Card Payment | Lumiere Skincare</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8f7f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 24px;
        }

        .payment-box {
            background: white;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            max-width: 420px;
            width: 100%;
            box-shadow: 0 4px 20px rgba(0,0,0,.06);
        }

        h2 {
            color: #30382F;
        }

        p {
            color: #666;
            line-height: 1.6;
        }

        button {
            background: #526b59;
            color: white;
            border: 0;
            padding: 12px 24px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 16px;
            width: 100%;
        }
    </style>
</head>

<body>

    <div class="payment-box">

        <h2>Secure Card Payment</h2>

        <p>
            You are being redirected to ABA PayWay's
            secure payment page.
        </p>

        <p>Please do not close this page.</p>

        <form
            id="aba-card-form"
            method="POST"
            action="{{ $cardCheckout['action_url'] }}"
        >
            @foreach ($cardCheckout['fields'] as $name => $value)
                <input
                    type="hidden"
                    name="{{ $name }}"
                    value="{{ $value }}"
                >
            @endforeach

            <button type="submit">
                Continue to ABA PayWay
            </button>
        </form>

    </div>

    <script>
        window.addEventListener('load', function () {
            document.getElementById('aba-card-form').submit();
        });
    </script>

</body>
</html>
