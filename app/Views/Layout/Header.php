<header>
    <nav class="navbar navbar-expand-md navbar-dark bg-danger shadow-sm align-middle" style="background: url(https://i.postimg.cc/pLTDzfz8/download-2.jpg); no-repeat center center; background-size: 100% 100%; max-width: 80rem;; shadow-lg p-0 mb-5 aria-labelledby="navbarDropdown">
    
    
    
        <div class="container px-3">
            <a class="navbar-brand" href="<?= site_url() ?>"><i class="bi bi-slack px-2"></i><?= BASE_NAME ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <?php if (session()->has('userid')) : ?>
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link text-white" href="<?= site_url('keys') ?>"> ᴋᴇʏs</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white" href="<?= site_url('keys/generate') ?>"> ᴋᴇʏs ɢᴇɴᴇʀᴀᴛᴇ</a>
                        </li>
                        
                         <li class="nav-item">
                            <a class="nav-link text-white" href="<?= site_url('Server') ?>"> ᴏɴʟɪɴᴇ sʏsᴛᴇᴍ</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link text-white" href="<?= site_url('admin/manage-users') ?>"> ᴍᴀɴᴀɢᴇ ᴜsᴇʀs</a>
                        </li>
                       
                    </ul>
                    <div class="float-right">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item dropdown">
                               <a class="nav-link btn btn-info btn-lg dropdown-toggle text-white bg-success" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                   <i class="bi bi-person-circle pe-2 text-white"></i><?= getName($user)?>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-lg-start" style="background: url(https://i.postimg.cc/9007ZVq2/IM0818-010); no-repeat center center; background-size: 100% 100%; max-width: 80rem;; shadow-lg p-0 mb-5 aria-labelledby="navbarDropdown">
                                    <li>
                                        <a class="dropdown-item text-white bg-info btn btn-outline-danger" href="<?= site_url('settings') ?>">
                                            <i class="bi bi-gear"></i> ☠🅂🄸🅃🅃🄸🄽🄶🅂☠
                                        </a>
                                    </li>
                                   
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <?php if ($user->level == 1) : ?>
                                        <li class="dropdown-item text-white text-success">ᴀᴅᴍɪɴ</li>
                                        
                                        
                                        <li>
                                            <a class="dropdown-item text-white" href="<?= site_url('admin/create-referral') ?>">
                                                <i class="bi bi-people style="color: RED"></i> ᴄʀᴇᴀᴛᴇ ʀᴇғᴇʀʀᴀʟ ᴄᴏᴅᴇ
                                            </a>
                                        </li>
                                        
                                        <li>
                                        <a class="dropdown-item text-white" href="<?= site_url('lib') ?>">
                                            <i class="bi bi-upload"></i> ᴏɴʟɪɴᴇ ʟɪʙ ᴇᴅɪᴛ
                                        </a>
                                    </li>
                                    
                                   
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                    <?php endif; ?>
                                    <li>
                                        <a class="dropdown-item text-white" href="<?= site_url('logout') ?>">
                                            <i class="bi bi-box-arrow-in-left"></i> ᴀᴄᴄᴏᴜɴᴛ ʟᴏɢᴏᴜᴛ
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
            </div>
        <?php endif; ?>

        </div>
    </nav>
</header>