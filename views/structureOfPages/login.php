<div class="auth-card mx-auto">

    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <button class="nav-link active" type="button" data-show="login" data-tab="login" aria-current="true">Login</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" type="button" data-show="register" data-tab="register">Register</button>
        </li>
    </ul>

    <section data-view="login">
        <h1 class="visually-hidden">Login</h1>
        <form class="d-grid gap-3" data-action="auth.login" novalidate>
            <div>
                <label class="form-label" for="login-email">Email</label>
                <input class="form-control" id="login-email" name="email" type="email" autocomplete="email">
            </div>
            <div>
                <label class="form-label" for="login-password">Password</label>
                <div class="input-group">
                    <input class="form-control" id="login-password" name="password" type="password" autocomplete="current-password">
                    <button class="btn btn-outline-secondary" type="button" data-toggle-password aria-label="Show password">Show</button>
                </div>
            </div>

            <div class="text-danger small" data-message role="alert"></div>

            <button class="btn btn-dark" type="submit">Login</button>
            <button class="btn btn-link" type="button" data-show="forgot">Forgot password?</button>
        </form>
    </section>

    <section data-view="forgot" hidden>
        <h1 class="h4">Forgot password?</h1>
        <p class="text-muted">Enter your email and we will send you a link to reset your password.</p>
        <form class="d-grid gap-3" data-action="auth.forgot" novalidate>
            <div>
                <label class="form-label" for="forgot-email">Email</label>
                <input class="form-control" id="forgot-email" name="email" type="email" autocomplete="email">
            </div>

            <div class="small" data-message role="alert"></div>

            <button class="btn btn-dark" type="submit">Send reset link</button>
            <button class="btn btn-link" type="button" data-show="login">← Back to login</button>
        </form>
    </section>

    <section data-view="reset" hidden>
        <h1 class="h4">Set a new password</h1>
        <p class="text-muted">Enter your new password below.</p>
        <form class="d-grid gap-3" data-action="auth.reset" novalidate>
            <input type="hidden" id="reset-token" name="token" value="">
            <div>
                <label class="form-label" for="reset-password">New password * (min. 8 characters)</label>
                <div class="input-group">
                    <input class="form-control" id="reset-password" name="password" type="password" autocomplete="new-password">
                    <button class="btn btn-outline-secondary" type="button" data-toggle-password aria-label="Show password">Show</button>
                </div>
            </div>
            <div>
                <label class="form-label" for="reset-confirm">Confirm new password *</label>
                <div class="input-group">
                    <input class="form-control" id="reset-confirm" name="confirm_password" type="password" autocomplete="new-password">
                    <button class="btn btn-outline-secondary" type="button" data-toggle-password aria-label="Show password">Show</button>
                </div>
            </div>

            <div class="small" data-message role="alert"></div>

            <button class="btn btn-dark" type="submit">Save new password</button>
            <button class="btn btn-link" type="button" data-show="login">← Back to login</button>
        </form>
    </section>

    <section data-view="register" hidden>
        <h1 class="visually-hidden">Register</h1>
        <form class="d-grid gap-3" data-action="auth.register" novalidate>
            <div>
                <label class="form-label" for="register-name">Name *</label>
                <input class="form-control" id="register-name" name="name" type="text" autocomplete="name">
            </div>
            <div>
                <label class="form-label" for="register-email">Email *</label>
                <input class="form-control" id="register-email" name="email" type="email" autocomplete="email">
            </div>
            <div>
                <label class="form-label" for="register-password">Password * (min. 8 characters)</label>
                <div class="input-group">
                    <input class="form-control" id="register-password" name="password" type="password" autocomplete="new-password">
                    <button class="btn btn-outline-secondary" type="button" data-toggle-password aria-label="Show password">Show</button>
                </div>
            </div>
            <div>
                <label class="form-label" for="register-confirm">Confirm password *</label>
                <div class="input-group">
                    <input class="form-control" id="register-confirm" name="confirm_password" type="password" autocomplete="new-password">
                    <button class="btn btn-outline-secondary" type="button" data-toggle-password aria-label="Show password">Show</button>
                </div>
            </div>

            <div class="text-danger small" data-message role="alert"></div>

            <button class="btn btn-dark" type="submit">Register</button>
        </form>
    </section>
</div>
