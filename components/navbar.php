<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php?target=home"><img src="./assets/GadgetKu.png" alt="GadgetKu"> </a>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="pencetan navbar-nav ms-auto">
                <a class="nav-link" href="index.php?target=home">Home</a>
                <li class="pencetan dropdown">
                    <button class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                        Products
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="fw-bold dropdown-item" href="index.php?target=product">Show Products</a></li>
                        <?php if (isset($_SESSION['username'])) : ?>
                            <li><a class="fw-bold dropdown-item" href="index.php?target=inputproduct">Add Products</a></li>
                            <li><a class="fw-bold dropdown-item" href="index.php?target=manageproduct">Manage Products</a></li>
                        <?php endif; ?>
                    </ul>
                </li>
                <a class="nav-link" href="index.php?target=about">About</a>
                <a class="nav-link" href="index.php?target=feedback">Feedback</a>
                <a class="nav-link" href="index.php?target=credit">Simulasi Kredit</a>
                <?php if (isset($_SESSION['username'])) : ?>
                    <button type="button" class="btn btn-secondary fw-bold" onclick="if (confirm('Apakah Anda yakin ingin logout?')) { window.location.href='./components/logout.php'; }">Log out</button>
                <?php else : ?>
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-toggle="modal" data-bs-target="#loginModal">Log in</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
    </div>
</nav>


<!-- Modal Login -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <span>
                    <h5 class="modal-title" id="loginModalLabel">Log in</h5>
                </span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="functions.php" method="post">
                    <div class="mb-3">
                        <label for="loginUsername" class="form-label">Username</label>
                        <input type="text" class="form-control" id="loginUsername" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="loginPassword" class="form-label">Password</label>
                        <input type="password" class="form-control" id="loginPassword" name="password" required>
                    </div>
                    <div class="my-3 text-center">
                        <a class="fw-bold link-dark link-underline-opacity-0 link-opacity-10-hover" href="#" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">Forgot
                            Password?</a>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-secondary text-center fw-bold w-100" name="login">Log
                            in</button>
                    </div>
                </form>
                <div class="my-3">
                    <p class="text-center ">Don't have an account?<a class="fw-bold link-dark link-underline-opacity-0 link-opacity-10-hover" href="#" data-bs-toggle="modal" data-bs-target="#registerModal"> Register Here!</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Register -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <span>
                    <h5 class="modal-title" id="registerModalLabel">Register</h5>
                </span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="functions.php" method="post">
                    <div class="mb-3">
                        <label for="registerUsername" class="form-label">Username</label>
                        <input type="text" class="form-control" id="registerUsername" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="registerPassword" class="form-label">Password</label>
                        <input type="password" class="form-control" id="registerPassword" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirmPassword" name="confirm_password" required>
                    </div>
                    <button type="submit" class="btn btn-secondary fw-bold w-100" name="register">Register</button>
                    <div class="my-3 text-center">
                        <a class="fw-bold link-dark link-underline-opacity-0 link-opacity-10-hover" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Back to Log in</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Forgot Password -->
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <span>
                    <h5 class="modal-title" id="forgotPasswordModalLabel">Forgot Password</h5>
                </span>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="functions.php" method="post">
                    <div class="mb-3">
                        <label for="forgotEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="forgotEmail" name="email" required>
                    </div>
                    <button type="submit" class="btn btn-secondary fw-bold w-100" name="forgot_password">Kirim</button>
                    <div class="my-3 text-center">
                        <a class="fw-bold link-dark link-underline-opacity-0 link-opacity-10-hover" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Back to Log in</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>