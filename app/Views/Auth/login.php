00FF2C<?= $this->extend('Layout/Starter') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center pt-4">
    <div class="col-lg-4">
        <?= $this->include('Layout/msgStatus') ?>

                        <marquee width="100%" direction="alternate" height="25px" onmouseover="this.stop();" onmouseout="this.start();">

<strong> <p style="color:black;"> INFO :‐ PANEL DEVLOPED BY  </strong></strong> <a href="https://telegram.me/KunVanndy" class=" btn-buy text-danger">𝔻𝕐 𝔻𝔼𝕍𝔼𝕃𝕆ℙ𝔼ℝ</a>
          
   </marquee>
   
        
        <div class="card shadow-lg p-3 mb-3 text-dark" style="background: linear-gradient; max-width: 80rem;">
            <div class=" text-danger card-header h1 p-2">
             🅺🅷🅼🅴🆁 🅻🅾🅶🅸🅽
            </div>
            <div class="card-body">
                <?= form_open() ?>
                <div class="form-group mb-1">
                    <label for="username">Username</label>
                    <input type="text" class="text-success form-control mt-1" name="username" id="username" aria-describedby="help-username" placeholder="Your username" required minlength="4">
                    <?php if ($validation->hasError('username')) : ?>
                        <small id="help-username" class="form-text text-primary"><?= $validation->getError('username') ?></small>
                    <?php endif; ?>
                </div>
                <div class="form-group mb-3">
                    <label for="password">Password</label>
                    <input type="password" class="text-success form-control mt-2" name="password" id="password" aria-describedby="help-password" placeholder="Your password" required minlength="6">
                    <?php if ($validation->hasError('password')) : ?>
                        <small id="help-password" class="form-text text-primary"><?= $validation->getError('password') ?></small>
                    <?php endif; ?>
                </div>
                <div class="form-check mb-3">
                    <label class="form-check-label" data-bs-toggle="tooltip" data-bs-placement="top" title="Keep session more than 30 minutes">
                        <input type="checkbox" class="form-check-input" name="stay_log" id="stay_log" value="yes">
                        Stay login?
                    </label>
                </div>                <div class="form-group mb-2">
                    <button type="submit" class="btn btn-outline-danger"><i class="bi bi-box-arrow-in-right"></i> Log in</button>

                </div>
                <?= form_close() ?>
            </div>
        </div>
         <p class="text-center text-white after-card">
             <small class="shadow-lg p-0 mb-0 text-dark btn btn-outline-danger px-auto p-2 rounded" style="background: linear-gradien bg-light btn btn-outline-primary ;">   
                  TO BUY PANEL DM HERE :-
            <a href="https://t.me/OnwerAdminMenu" class="text-success">KHMER HASYO </a>
            </small>
            </p>
         <p class="text-center text-white after-card">
           <div class="shadow-lg p-0 mb-0 text-dark px-auto p-2 " role="alert" style="background: linear-gradient(1.0turn,#0, #15, #3256);">
                  TO BUY PANEL DM HERE :-
                <a href="<?= site_url('register') ?>" class="text-danger ">Register here</a>
            </small>
        </p>
    </div>
</div>

<?= $this->endSection() ?>