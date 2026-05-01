<?php
session_start();

    if (isset($_SESSION['mensagem'])):
?>

<div class="alert alert-warning alert-dismissible faded show" role="alert">
    <?= $_SESSION['mensagem']; ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria_label="Close"></button>
</div>

<?php
    unset($_SESSION['mensagem']);
    endif;
?>