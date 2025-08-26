<?php
session_start();


$message = $_SESSION['message'] ?? null;
$message_type = $_SESSION['message_type'] ?? 'success';


unset($_SESSION['message'], $_SESSION['message_type']);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <section class="vh-100 login-section">
        <div class="container py-5 h-100">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col col-xl-10">
                    <div class="card login-card">
                        <div class="row g-0">
                            <div class="col-md-6 col-lg-5 d-none d-md-block">
                                <img src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-login-form/img1.webp"
                                    alt="register form" class="img-fluid login-image" />
                            </div>

                            <div class="col-md-6 col-lg-7 d-flex align-items-center">
                                <div class="card-body p-4 p-lg-5 text-black">
                                    <form method="POST" action="register.php">
                                        <div class="d-flex align-items-center mb-3 pb-1">
                                            <span class="h1 fw-bold mb-0 logo-text">Register</span>
                                        </div>

                                        <h5 class="fw-normal mb-3 pb-3 subtitle">Create your account</h5>

                                        <?php if ($message): ?>
                                            <div class="alert alert-<?= $message_type === 'success' ? 'success' : 'danger' ?>" role="alert">
                                                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                        <?php endif; ?>

                                        <div class="form-outline mb-4">
                                            <input type="text" id="name_id" name="name"
                                                class="form-control form-control-lg custom-input"
                                                placeholder="Your name" required />
                                            <label class="form-label custom-label" for="name_id">Name</label>
                                        </div>

                                        <div class="form-outline mb-4">
                                            <input type="email" id="email_id" name="email"
                                                class="form-control form-control-lg custom-input"
                                                placeholder="Email address" required />
                                            <label class="form-label custom-label" for="email_id">Email address</label>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-4">
                                                <div class="form-outline">
                                                    <input type="password" id="password_id" name="password"
                                                        class="form-control form-control-lg custom-input"
                                                        placeholder="Password" required />
                                                    <label class="form-label custom-label" for="password_id">Password</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-4">
                                                <div class="form-outline">
                                                    <input type="password" id="password_confirmation_id" name="password_confirmation"
                                                        class="form-control form-control-lg custom-input"
                                                        placeholder="Confirm password" required />
                                                    <label class="form-label custom-label" for="password_confirmation_id">Confirm Password</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="pt-1 mb-4">
                                            <button class="btn btn-lg btn-block login-btn" type="submit">LOGIN</button>
                                        </div>

                                        <a class="small forgot-link" href="#!">Forgot password?</a>

                                        <p class="mb-4 register-text">
                                            You have an account?
                                            <a href="login.php" class="register-link">Login here</a>
                                        </p>

                                        <div class="text-center mt-4">
                                            <img src="assets/epitechlogo.png" alt="Company Logo"
                                                class="img-fluid mx-auto d-block w-50">
                                        </div>
                                    </form>
                                </div>
                            </div> 
                        </div> 
                    </div> 
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
