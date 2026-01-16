<?php
require('index4.php');
require('index5.php');
require('index6.php');
require('index7.php');
class Supereroe {
    public $attack;
    public $defence;
    public static $counter = 0;
    public function __construct(Attacco $attacco, Difesa $difesa) {
        $this->attack = $attacco;
        $this->defence = $difesa;
        self::$counter++;
    }
    public function colpo() {
        return $this->attack->attack();
    }
    public function protezione() {
        return $this->defence->defence();
    }
}
$ironman = new Supereroe(new Laser(), new Scudo());
// var_dump($ironman);
$ironman->colpo();
$ironman->protezione();
echo Supereroe::$counter . "\n";
$ironman2 = new Supereroe(new Energy(), new Volo());
echo Supereroe::$counter . "\n";