<?php
// Generated Code Do Not Modify
namespace org\allbinary\string;

class CommonPhoneStrings extends \java\lang\Object_ {
    public $UP = null;
    public $DOWN = null;
    public $LEFT = null;
    public $RIGHT = null;
    public $ZERO = null;
    public $ONE = null;
    public $TWO = null;
    public $THREE = null;
    public $FOUR = null;
    public $FIVE = null;
    public $SIX = null;
    public $SEVEN = null;
    public $EIGHT = null;
    public $NINE = null;
    public $POUND = null;
    public $STAR = null;
    public $FIRE = null;
    public static $jci_CommonPhoneStrings = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_CommonPhoneStrings) {
            return;
        }
        self::$jci_CommonPhoneStrings = true;
        self::$instance = (new \org\allbinary\string\CommonPhoneStrings())->jinit_CommonPhoneStrings_0();
    }

    public function initFields_CommonPhoneStrings() {
        $this->UP = 'UP';
        $this->DOWN = 'DOWN';
        $this->LEFT = 'LEFT';
        $this->RIGHT = 'RIGHT';
        $this->ZERO = '0';
        $this->ONE = '1';
        $this->TWO = '2';
        $this->THREE = '3';
        $this->FOUR = '4';
        $this->FIVE = '5';
        $this->SIX = '6';
        $this->SEVEN = '7';
        $this->EIGHT = '8';
        $this->NINE = '9';
        $this->POUND = '#';
        $this->STAR = '*';
        $this->FIRE = 'FIRE';
        return $this;
    }

    public function jinit_CommonPhoneStrings_0() {
        $this->jinit_Object_0();
        $this->initFields_CommonPhoneStrings();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\string\CommonPhoneStrings::jclinit();

