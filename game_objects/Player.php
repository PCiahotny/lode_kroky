<?php
class Player extends GameBase
{
    protected static ?Player $instance = null;

    protected function logout() : void{

    }

    protected function login() : void {

    }

    protected function register() : void {

    }

    public function logged(): bool
    {
        return isset($_SESSION['id']) && $_SESSION['id'] > 0;
    }

    public function init() : void
    {
        if(GameBase::getRouteAtIndex(0) == 'user') {
            if (self::isPost()) {
                switch (GameBase::getRouteAtIndex(1)) {
                    case 'login':
                        $this->login();
                        break;
                    case 'register':
                        $this->register();
                        break;
                    case 'logout':
                        $this->logout();
                        break;
                }
            }
        }
    }

    public function render() : void
    {
        if(!self::isPost()){ ?>
            <div>
                <form method="post" class="cover">
                    <h2><?= GameBase::getRouteAtIndex(1) == 'login' ?  'přihlášení' : 'registrace' ?></h2>
                    <label>jméno: <input type="text" name="name" value="<?= $_POST['name'] ?? '' ?>" id="name" /></label>
                    <label>heslo: <input type="password" name="password" value="" id="password" /></label>
                    <button name="action" value="login" type="submit">přihlásit se</button>
                </form>
            </div>
        <?php }
    }

    public static function getInstance() : self
    {
        if(self::$instance == null){
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getUserLinks() : void
    {
        if($this->logged()){ ?>
                <div><a href="#">uživatel <?= $_SESSION['user'] ?></a> <a href="<?= GameBase::getRouteLink('/user/logout') ?>">odhlásit</a></div>
        <?php } else{ ?>
            <div><a href="<?= GameBase::getRouteLink("/user/login") ?>">přihlášení</a> / <a href="<?= GameBase::getRouteLink("/user/register") ?>">registrace</a> </div>
        <?php }
    }

}






