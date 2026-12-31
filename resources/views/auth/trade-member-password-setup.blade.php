<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Your Password | FreightConnect</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .password-card {
            width: 100%;
            max-width: 440px;
            padding: 40px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, .08);
        }

        h2 {
            color: #1b365d;
            margin-top: 0;
        }

        p {
            color: #64748b;
            line-height: 1.6;
        }

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: 600;
            color: #334155;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 15px;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 14px;
            border: none;
            border-radius: 7px;
            background: #1b365d;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        button:hover {
            background: #294d7d;
        }

        .error {
            margin-top: 8px;
            color: #dc2626;
            font-size: 13px;
        }

        .validation-errors {
            padding: 12px;
            background: #fef2f2;
            border-radius: 7px;
            color: #b91c1c;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="password-card">

    <h2>FreightConnect</h2>

    <h3>Set Your Password</h3>

    <p>
        Create a secure password for your Trade Member account.
    </p>

    @if ($errors->any())
        <div class="validation-errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('trade-member.password.setup.store', ['token' => $token]) }}">

        @csrf

        <label for="password">New Password</label>

        <input
            type="password"
            id="password"
            name="password"
            minlength="12"
            autocomplete="new-password"
            required
        >

        <label for="password_confirmation">Confirm Password</label>

        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            minlength="12"
            autocomplete="new-password"
            required
        >

        <button type="submit">
            Set Password
        </button>

    </form>

</div>

</body>
</html>