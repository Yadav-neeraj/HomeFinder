<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - GPS</title>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="admin-theme.css">
</head>
<body class="admin-body">
    <div class="admin-auth-shell">
        <div class="admin-auth-card">
            <section class="admin-auth-showcase">
                <div class="admin-brand mb-4">
                    <span class="admin-brand-icon"><i class="fa fa-home"></i></span>
                    <span class="admin-brand-text">GPS</span>
                </div>
                <span class="admin-kicker">Admin Workspace</span>
                <h1 class="admin-hero-title text-white mt-4">Client panel ki look ke saath secure backend access.</h1>
                <p class="admin-auth-copy mb-0">
                    Lead tracking, property management aur content operations ko ek clean professional panel me manage kijiye.
                </p>
            </section>

            <section class="admin-auth-form">
                <div class="mb-4">
                    <span class="admin-kicker">Welcome Back</span>
                    <h2 class="admin-section-title mt-3">Admin Login</h2>
                    <p class="admin-auth-note mb-0">Apne credentials enter karke dashboard access kijiye.</p>
                </div>

                <form action="../backend/api/admin-login.php" method="POST" class="admin-stack">
                    <div>
                        <label class="admin-label" for="username">Username</label>
                        <input id="username" type="text" name="username" class="form-control" placeholder="Enter username" required>
                    </div>
                    <div>
                        <label class="admin-label" for="password">Password</label>
                        <input id="password" type="password" name="password" class="form-control" placeholder="Enter password" required>
                    </div>
                    <button class="btn btn-admin-primary w-100">Login to Admin Panel</button>
                </form>

                <div class="admin-divider"></div>

                <div class="admin-helper-links">
                    <a href="../index.html" class="btn btn-admin-soft">Back to Website</a>
                </div>
            </section>
        </div>
    </div>
</body>
</html>
