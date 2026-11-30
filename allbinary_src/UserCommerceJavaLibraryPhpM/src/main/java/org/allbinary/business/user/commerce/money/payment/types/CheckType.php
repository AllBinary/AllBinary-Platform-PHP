<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\payment\types;

class CheckType extends \java\lang\Object_ {
    public $types = null;
    public static $jci_CheckType = false;

    public static function jclinit() {
        if (self::$jci_CheckType) {
            return;
        }
        self::$jci_CheckType = true;
    }

    public function initFields_CheckType() {
        $this->types = \JR::arr(['Check', 'Money Order', 'Cashiers Check']);
        return $this;
    }
    public function jinit_CheckType_0() {
        $this->jinit_Object_0();
        $this->initFields_CheckType();
        return $this;
    }
}

\org\allbinary\business\user\commerce\money\payment\types\CheckType::jclinit();

