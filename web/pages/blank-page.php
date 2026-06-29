<?php

require '../yii-init.php';

// Panggil fungsi auth
 $userData = checkAuth();
$this->data([
    'pageTitle' => '-',
    'menuActive' => '-',
    'subMenuActive' => '-',
    'breadcrumbs' => ['Home', 'Page']
]);
?>

<?php $this->begin('style') ?>
<?php $this->end() ?>

<?php $this->begin('content') ?>
<?php $this->end() ?>

<?php $this->begin('modal') ?>
<?php $this->end() ?>

<?php $this->begin('script') ?>
<?php $this->end() ?>







