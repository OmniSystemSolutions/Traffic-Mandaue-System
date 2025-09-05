<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Login</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root{
            --bg1:#0f3d7a; --bg2:#0b73ff; --bg3:#72b2ff;
            --glass: rgba(255,255,255,.14);
            --stroke: rgba(255,255,255,.28);
            --text: #eef4ff;
            --muted: #d7e6ff;
            --input-bg: rgba(255,255,255,.10);
            --input-stroke: rgba(255,255,255,.25);
            --focus:#a9d3ff;
            --btn1:#3a8fff; --btn2:#1c5ed6;
            --error:#ff6464;
            --radius: 18px;
        }

        *{box-sizing:border-box}
        html,body{height:100%}
        body{
            margin:0;
            font-family:Inter,system-ui,Segoe UI,Roboto,Arial,Helvetica,sans-serif;
            color:var(--text);
            background: radial-gradient(1200px 1200px at 85% -10%, var(--bg3) 0%, transparent 40%),
                                    radial-gradient(800px 800px at -10% 110%, var(--bg2) 0%, transparent 45%),
                                    linear-gradient(160deg,var(--bg1),#09234d 60%);
            display:grid;
            place-items:center;
            padding:24px;
        }

        .wrap{
            width:100%;
            max-width:420px;
        }

        .card{
            background: var(--glass);
            border: 1px solid var(--stroke);
            border-radius: var(--radius);
            backdrop-filter: blur(18px) saturate(140%);
            -webkit-backdrop-filter: blur(18px) saturate(140%);
            box-shadow:
                0 12px 40px rgba(0,0,0,.25),
                inset 0 1px 0 rgba(255,255,255,.18);
            padding: 24px;
        }

        .brand{
            display:flex; align-items:center; gap:12px; margin-bottom:18px;
        }
        .brand-badge{
            width:44px;height:44px;border-radius:12px;
            background: linear-gradient(145deg, var(--bg3), var(--bg2));
            display:grid;place-items:center;
            color:#0a2a5e;font-weight:800;letter-spacing:.5px;
            border:1px solid rgba(255,255,255,.5);
            box-shadow: inset 0 1px 0 rgba(255,255,255,.6);
        }
        h1{
            font-size:1.25rem; line-height:1.2; margin:0; font-weight:700;
        }
        p.sub{
            margin:.25rem 0 0; color:var(--muted); font-size:.9rem;
        }

        form{ display:grid; gap:14px; margin-top:12px; }

        label{
            display:block; font-size:.85rem; color:var(--muted); margin-bottom:6px;
        }

        .field{
            position:relative;
            background: var(--input-bg);
            border:1px solid var(--input-stroke);
            border-radius: 14px;
            padding: 12px 14px;
            display:flex; align-items:center; gap:10px;
            transition:border .2s ease, background .2s ease, box-shadow .2s ease;
        }
        .field:focus-within{
            border-color: var(--focus);
            background: rgba(255,255,255,.14);
            box-shadow: 0 0 0 4px rgba(169,211,255,.18);
        }
        .field input{
            appearance:none;
            background:transparent;
            border:none; outline:none;
            width:100%;
            color:var(--text);
            font-size:1rem;
        }
        .field input::placeholder{ color:rgba(255,255,255,.6) }

        .hint{
            display:flex; justify-content:space-between; align-items:center;
            font-size:.85rem; margin-top:2px;
        }
        .hint a{
            color:#e9f2ff; text-decoration:none; opacity:.9;
        }
        .hint a:hover{ text-decoration:underline; }

        .btn{
            border:none; outline:none; cursor:pointer;
            padding:12px 14px; border-radius: 14px;
            font-weight:700; font-size:1rem; letter-spacing:.2px;
            background: linear-gradient(180deg,var(--btn1),var(--btn2));
            color:white;
            box-shadow: 0 8px 24px rgba(28,94,214,.45),
                                    inset 0 1px 0 rgba(255,255,255,.35);
            transition: transform .06s ease, filter .2s ease, box-shadow .2s ease;
        }
        .btn:active{ transform: translateY(1px) scale(.99) }
        .btn:hover{ filter: brightness(1.05) }

        .divider{
            margin: 10px 0 4px; height:1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.25), transparent);
            border:none;
        }

        .error{
            color:var(--error); font-size:.85rem; margin-top:6px;
        }

        /* Larger screens */
        @media (min-width: 520px){
            .card{ padding:28px }
            h1{ font-size:1.35rem }
        }

        /* Motion-respect */
        @media (prefers-reduced-motion: reduce){
            *{transition:none !important}
        }
    </style>
</head>
<body>
    <main class="wrap" aria-label="Login">
        <section class="card" role="dialog" aria-modal="true" aria-labelledby="login-title">
            <div class="brand">
                <img src="{{ asset('images/side-logo.png') }}" alt="side-logo" style="width: 25%;">
                <div>
                    <h1 id="login-title">Welcome back</h1>
                    <p class="sub">Sign in to continue</p>
                </div>
            </div>

            <form id="loginForm" action="{{ route('login.attempt') }}" method="post" novalidate>
                @csrf

                <!-- Email -->
                <div>
                    <label for="email">Email</label>
                    <div class="field">
                        <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none">
                            <path d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5Zm0 2c-5 0-9 2.5-9 5.5A1.5 1.5 0 0 0 4.5 21h15A1.5 1.5 0 0 0 21 19.5C21 16.5 17 14 12 14Z" stroke="currentColor" stroke-width="1.4"/>
                        </svg>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="Enter your email" autocomplete="username" required />
                    </div>
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password">Password</label>
                    <div class="field">
                        <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none">
                            <path d="M17 11V8a5 5 0 0 0-10 0v3" stroke="currentColor" stroke-width="1.4"/>
                            <rect x="4" y="11" width="16" height="9" rx="2.2" stroke="currentColor" stroke-width="1.4"/>
                        </svg>
                        <input id="password" name="password" type="password" placeholder="••••••••" autocomplete="current-password" required />
                    </div>
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="hint">
                    <div></div>
                    <a href="#">Forgot password?</a>
                </div>

                <button class="btn" type="submit">Sign in</button>

                @if($errors->any())
                    <div class="error">{{ $errors->first() }}</div>
                @endif
            </form>

        </section>
    </main>
</body>
</html>
