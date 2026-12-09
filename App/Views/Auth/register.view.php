<?php

/** @var string[] $errors */
/** @var string $username */
/** @var string $email */
/** @var \Framework\Support\LinkGenerator $link */
?>

<div class="py-4 container flex-grow-1 d-flex flex-column justify-content-center">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-5">
            <section class="card f1-karta">
                <div class="card-body p-4 position-relative z-1">
                    <h2 class="f1-font text-uppercase fs-3 karta-nadpis">Registrácia</h2>

                    <?php if (!empty($errors)) : ?>
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error) : ?>
                                    <li><?= e($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?= e($link->url('auth.register')) ?>">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="username" class="form-label">Používateľské meno</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="username"
                                    name="username"
                                    value="<?= e($username) ?>"
                                    minlength="3"
                                    maxlength="50"
                                    required
                                    autofocus
                                >
                            </div>

                            <div class="col-12">
                                <label for="email" class="form-label">E-mail</label>
                                <input
                                    type="email"
                                    class="form-control"
                                    id="email"
                                    name="email"
                                    value="<?= e($email) ?>"
                                    maxlength="255"
                                    required
                                >
                            </div>

                            <div class="col-12">
                                <label for="password" class="form-label">Heslo (aspoň 8 znakov)</label>
                                <input
                                    type="password"
                                    class="form-control"
                                    id="password"
                                    name="password"
                                    minlength="8"
                                    autocomplete="new-password"
                                    required
                                >
                            </div>

                            <div class="col-12">
                                <label for="confirm_password" class="form-label">Potvrď heslo</label>
                                <input
                                    type="password"
                                    class="form-control"
                                    id="confirm_password"
                                    name="confirm_password"
                                    minlength="8"
                                    autocomplete="new-password"
                                    required
                                >
                            </div>

                            <div class="col-12">
                                <button type="submit" name="submit"
                                        class="btn btn-danger w-100 text-uppercase fw-bold">Zaregistrovať sa</button>
                            </div>
                        </div>
                    </form>

                    <p class="text-center text-body-secondary mt-3 mb-0">
                        Už máš účet?
                        <a href="<?= e($link->url('auth.login')) ?>" class="link-danger">Prihlás sa</a>
                    </p>
                </div>
            </section>
        </div>
    </div>
</div>