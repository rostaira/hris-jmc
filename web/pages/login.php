<?php

$this->data([
    'pageTitle' => 'Login Page',
    'menuActive' => 'Login',
]);
?>

<?php $this->begin('style') ?>
<?php $this->end() ?>

<?php $this->begin('content') ?>
<div class="container-xl">
    <div class="card-tabs">
        <ul class="nav nav-tabs">
            <li class="nav-item"><a href="#humanity" class="nav-link active" data-bs-toggle="tab">Humanity</a></li>
            <li class="nav-item"><a href="#nature" class="nav-link" data-bs-toggle="tab">Nature</a></li>
            <li class="nav-item"><a href="#futuristik" class="nav-link" data-bs-toggle="tab">Futuristik</a></li>
        </ul>
        <div class="tab-content">
            <div class="card tab-pane active" id="humanity">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <a class="card card-link" target="_blank" href="login/index.php?page=login-humanity-1">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <span class="avatar rounded">H1</span>
                                        </div>
                                        <div class="col">
                                            <div class="font-weight-medium">Humanity 1</div>
                                            <div class="text-secondary">Humanity</div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-lg-4">
                            <a class="card card-link" target="_blank" href="login/index.php?page=login-humanity-2">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <span class="avatar rounded">H2</span>
                                        </div>
                                        <div class="col">
                                            <div class="font-weight-medium">Humanity 2</div>
                                            <div class="text-secondary">Humanity</div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card tab-pane" id="nature">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <a class="card card-link" target="_blank" href="login/index.php?page=login-nature">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <span class="avatar rounded">N1</span>
                                        </div>
                                        <div class="col">
                                            <div class="font-weight-medium">Nature Basic</div>
                                            <div class="text-secondary">Nature</div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-lg-4">
                            <a class="card card-link" target="_blank" href="login/index.php?page=login-nature-slider">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <span class="avatar rounded">N2</span>
                                        </div>
                                        <div class="col">
                                            <div class="font-weight-medium">Nature With Image Slider</div>
                                            <div class="text-secondary">Nature</div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <div class="col-lg-4">
                            <a class="card card-link" target="_blank" href="login/index.php?page=login-nature-random">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <span class="avatar rounded">N3</span>
                                        </div>
                                        <div class="col">
                                            <div class="font-weight-medium">Nature With Random Image</div>
                                            <div class="text-secondary">Nature</div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card tab-pane" id="futuristik">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <a class="card card-link" target="_blank" href="login/index.php?page=login-futuristik-basic">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <span class="avatar rounded">F1</span>
                                        </div>
                                        <div class="col">
                                            <div class="font-weight-medium">Futuristik Basic</div>
                                            <div class="text-secondary">Futuristik</div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-4">
                            <a class="card card-link" target="_blank" href="login/index.php?page=login-futuristik-2">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-auto">
                                            <span class="avatar rounded">F2</span>
                                        </div>
                                        <div class="col">
                                            <div class="font-weight-medium">Futuristik 2</div>
                                            <div class="text-secondary">Futuristik</div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<?php $this->end() ?>

<?php $this->begin('modal') ?>
<?php $this->end() ?>

<?php $this->begin('script') ?>
<?php $this->end() ?>
