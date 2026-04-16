<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — AMR AQUARIUM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
        * { font-family: 'Poppins', sans-serif; }

        body {
            min-height: 100vh;
            background: url('https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=1400&q=80') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg, rgba(5,30,80,.85), rgba(2,80,120,.75));
        }

        .login-wrap {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 420px;
            padding: 1rem;
        }

        .login-card {
            background: rgba(255,255,255,.1);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 20px 60px rgba(0,0,0,.4);
        }

        .brand-logo {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .brand-logo .fish-circle {
            width: 80px; height: 80px;
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 2.2rem;
            margin: 0 auto 1rem;
            box-shadow: 0 0 30px rgba(14,165,233,.5);
        }
        .brand-logo h4 { color: #fff; font-weight: 700; margin: 0; letter-spacing: 1px; }
        .brand-logo p { color: rgba(255,255,255,.6); font-size: .8rem; margin: 0; }

        .form-label { color: rgba(255,255,255,.8); font-size: .82rem; font-weight: 500; }
        .input-group-text {
            background: rgba(255,255,255,.1);
            border: 1.5px solid rgba(255,255,255,.2);
            border-right: none;
            color: rgba(255,255,255,.7);
        }
        .form-control {
            background: rgba(255,255,255,.1);
            border: 1.5px solid rgba(255,255,255,.2);
            border-left: none;
            color: #fff;
            font-size: .88rem;
        }
        .form-control::placeholder { color: rgba(255,255,255,.4); }
        .form-control:focus {
            background: rgba(255,255,255,.15);
            border-color: rgba(56,189,248,.6);
            color: #fff;
            box-shadow: 0 0 0 3px rgba(56,189,248,.2);
        }
        .input-group-text { border-radius: 8px 0 0 8px !important; }
        .form-control { border-radius: 0 8px 8px 0 !important; }

        .btn-masuk {
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: .75rem;
            border-radius: 10px;
            width: 100%;
            font-size: .95rem;
            letter-spacing: .5px;
            box-shadow: 0 4px 20px rgba(14,165,233,.4);
            transition: all .2s;
        }
        .btn-masuk:hover {
            background: linear-gradient(135deg, #38bdf8, #0ea5e9);
            transform: translateY(-1px);
            box-shadow: 0 6px 25px rgba(14,165,233,.5);
        }

        .back-link { color: rgba(255,255,255,.6); font-size: .82rem; text-decoration: none; }
        .back-link:hover { color: #7dd3fc; }

        .alert { border-radius: 10px; font-size: .85rem; }

        /* Bubble animations */
        .bubble {
            position: fixed;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
            animation: rise 8s infinite ease-in;
            pointer-events: none;
        }
        @keyframes rise {
            0% { transform: translateY(100vh) scale(0); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: .4; }
            100% { transform: translateY(-100px) scale(1); opacity: 0; }
        }
    </style>
</head>
<body>
    {{-- Bubbles --}}
    <div class="bubble" style="width:60px;height:60px;left:10%;animation-delay:0s;animation-duration:9s;"></div>
    <div class="bubble" style="width:30px;height:30px;left:25%;animation-delay:2s;animation-duration:7s;"></div>
    <div class="bubble" style="width:80px;height:80px;left:60%;animation-delay:4s;animation-duration:11s;"></div>
    <div class="bubble" style="width:20px;height:20px;left:80%;animation-delay:1s;animation-duration:8s;"></div>
    <div class="bubble" style="width:45px;height:45px;left:45%;animation-delay:6s;animation-duration:10s;"></div>

    <div class="login-wrap">
        <div class="login-card">
            <div class="brand-logo">
                <div class="fish-circle">🐠</div>
                <h4>AMR AQUARIUM</h4>
                <p>Admin Panel</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger py-2 mb-3">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email') }}" placeholder="admin@tokoikan.com" required autofocus>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control"
                               placeholder="••••••••" required>
                    </div>
                </div>
                <button type="submit" class="btn-masuk">
                    <i class="bi bi-box-arrow-in-right me-2"></i>LOGIN
                </button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('home') }}" class="back-link">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke website
                </a>
            </div>
        </div>
    </div>
</body>
</html>