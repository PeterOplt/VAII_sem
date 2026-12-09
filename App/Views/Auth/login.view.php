<?php

/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */

?>

<div class="container flex-grow-1 d-flex flex-column justify-content-center">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-5">
            <div class="card f1-karta">
                <div class="card-body p-4 position-relative z-1">
                    <h5 class="f1-font text-uppercase fs-3 karta-nadpis">Prihlásenie</h5>
                    <div class="text-center text-danger mb-3">
                        <?= e($message ?? null) ?>
                    </div>
                    <form class="form-signin" method="post" action="<?= $link->url("login") ?>">
                        <div class="form-label-group mb-3">
                            <label for="username" class="form-label">Meno</label>
                            <input name="username" type="text" id="username" class="form-control" placeholder="Username"
                                   required autofocus>
                        </div>

                        <div class="form-label-group mb-3">
                            <label for="password" class="form-label">Heslo</label>
                            <input name="password" type="password" id="password" class="form-control"
                                   placeholder="Password" required>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-danger w-100 text-uppercase fw-bold" type="submit" name="submit">Log in
                            </button>
                        </div>
                    </form>
                    <p class="text-center text-body-secondary mt-3 mb-0">
                        Nemáš účet? <a href="<?= $link->url('auth.register') ?>">Zaregistruj sa</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
