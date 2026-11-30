<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\capital;

class Capital extends \java\lang\Object_ {
    public $value = 0;
    public static $jci_Capital = false;

    public static function jclinit() {
        if (self::$jci_Capital) {
            return;
        }
        self::$jci_Capital = true;
    }

    public function initFields_Capital() {
        return $this;
    }
    public function jinit_Capital_0() {
        $this->jinit_Object_0();
        $this->initFields_Capital();
        return $this;
    }
    public function getTotalMoney_0() {
        return $this->value;
    }
    public function removeMoney_1($points) {
        $this->value = \JR::i32($this->value - $points);
    }
    public function addMoney_1($points) {
        $this->value = \JR::i32($this->value + $points);
    }
}

\org\allbinary\game\layer\capital\Capital::jclinit();

