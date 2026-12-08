<?php
require __DIR__ . '/../app/bootstrap.php';
only_post();
csrf_check();
end_session();
session_start();
session_regenerate_id(true);
flash('success', t('ok_logout'));
redirect('login.php');
