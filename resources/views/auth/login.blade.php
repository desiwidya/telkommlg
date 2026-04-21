<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - QC Monitoring Telkom</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at top right, rgba(37, 99, 235, 0.35), transparent 35%),
                radial-gradient(circle at bottom left, rgba(14, 165, 233, 0.25), transparent 35%),
                linear-gradient(125deg, #020617 0%, #0f172a 50%, #1e3a8a 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .overlay {
            width: 100%;
            max-width: 430px;
        }

        .box {
            background: rgba(255, 255, 255, 0.97);
            border: 1px solid rgba(148, 163, 184, 0.25);
            backdrop-filter: blur(4px);
            padding: 2rem;
            border-radius: 18px;
            box-shadow: 0 24px 45px rgba(2, 6, 23, 0.45);
        }

        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-bottom: 0.5rem;
        }

        .brand img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .box h1 {
            color: #0f172a;
            font-size: 1.45rem;
            text-align: center;
        }

        .box p {
            margin-bottom: 1.6rem;
            font-size: 0.9rem;
            color: #64748b;
            text-align: center;
        }

        .form-group {
            margin-bottom: 1rem;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 0.4rem;
            font-size: 0.85rem;
            color: #334155;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 0.75rem 0.8rem;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 0.9rem;
            transition: border 0.2s, box-shadow 0.2s;
        }

        input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
        }

        button {
            width: 100%;
            padding: 0.75rem;
            background: linear-gradient(120deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        button:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(37, 99, 235, 0.32);
        }

        .alert {
            background: #fff1f2;
            color: #9f1239;
            border: 1px solid #fecdd3;
            padding: 0.75rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            font-size: 0.84rem;
            text-align: left;
        }

        .error {
            color: #dc2626;
            font-size: 0.75rem;
            margin-top: 0.25rem;
            display: block;
        }

        @media (max-width: 480px) {
            .box {
                padding: 1.5rem 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="overlay">
        <div class="box">
            <div class="brand">
                <img src="{{ asset('images/logo-telkom.png') }}" alt="Logo Telkom Akses">
                <h1>QC Monitoring</h1>
            </div>
            <p>Telkom Indonesia</p>

            @if ($errors->any())
                <div class="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ url('/authenticate') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required autofocus value="{{ old('username') }}">
                    @error('username')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                    @error('password')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
