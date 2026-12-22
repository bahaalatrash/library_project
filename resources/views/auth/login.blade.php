<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login | Library Hub</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 LTR & Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --main-white: #EFEFEF;
            --dark-teal: #007267;
            --light-teal: #8AD5C3;
            --primary-gradient: linear-gradient(135deg, #007267, #8AD5C3);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--main-white);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .login-card {
            background: #ffffff;
            border: 1px solid rgba(0, 114, 103, 0.1);
            border-radius: 20px;
            box-shadow: 0 12px 32px rgba(0, 114, 103, 0.08);
            width: 100%;
            max-width: 430px;
            overflow: hidden;
        }

        .login-header {
            background: var(--primary-gradient);
            padding: 2rem 1.75rem;
            color: #ffffff;
            text-align: center;
        }

        .brand-badge {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(6px);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 0.75rem;
        }

        .form-control {
            background-color: var(--main-white);
            border: 1px solid transparent;
            border-radius: 12px;
            padding: 0.7rem 0.95rem;
            font-size: 0.92rem;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            background-color: #ffffff;
            border-color: var(--dark-teal);
            box-shadow: 0 0 0 0.2rem rgba(0, 114, 103, 0.14);
        }

        .btn-login {
            background: var(--primary-gradient);
            border: none;
            color: #ffffff;
            font-weight: 700;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            transition: transform 0.15s ease, box-shadow 0.2s ease;
        }

        .btn-login:hover {
            color: #ffffff;
            box-shadow: 0 6px 18px rgba(0, 114, 103, 0.28);
            transform: translateY(-1px);
        }

        .error {
            display: block;
            color: #dc3545;
            font-size: 0.8rem;
            margin-top: 0.35rem;
            font-weight: 500;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="login-header">
            <div class="brand-badge">
                <i class="bi bi-book-half"></i>
            </div>
            <h4 class="fw-bold mb-1">Library Hub</h4>
            <p class="mb-0 small opacity-90">Sign in to manage books, members & loans</p>
        </div>

        <div class="p-4 p-sm-4">
            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small" style="color: var(--dark-teal);">email :</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="name@example.com" required autofocus>
                    @error('email')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold small" style="color: var(--dark-teal);">password :</label>
                    <input id="password" type="password" name="password" class="form-control" placeholder="••••••••" required>
                    @error('password')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-login w-100">login</button>
            </form>
        </div>
    </div>  

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
