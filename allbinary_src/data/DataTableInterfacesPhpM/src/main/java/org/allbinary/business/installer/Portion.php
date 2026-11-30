<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\installer;

class Portion extends \java\lang\Object_ {
    public $current = null;
    public $total = null;
    public static $jci_Portion = false;

    public static function jclinit() {
        if (self::$jci_Portion) {
            return;
        }
        self::$jci_Portion = true;
    }

    public function initFields_Portion() {
        return $this;
    }
    public function jinit_Portion_1($hashMap) {
        $this->jinit_Object_0();
        $this->initFields_Portion();
        $this->current = $hashMap->get_1('current');
        $this->total = $hashMap->get_1('total');
        return $this;
    }
    public function getCurrent_0() {
        return $this->current;
    }
    public function getTotal_0() {
        return $this->total;
    }
}

\org\allbinary\business\installer\Portion::jclinit();

