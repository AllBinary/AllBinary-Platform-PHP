<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\user\commerce\money\tax\components;

class TaxData extends \java\lang\Object_ {
    public static $jci_TaxData = false;
    public static $NAME = 'TAX_NAME';
    public static $RATE = 'TAX_RATE';

    public static function jclinit() {
        if (self::$jci_TaxData) {
            return;
        }
        self::$jci_TaxData = true;
    }

    public function initFields_TaxData() {
        return $this;
    }
    public function jinit_TaxData_0() {
        $this->jinit_Object_0();
        $this->initFields_TaxData();
        return $this;
    }
}

\org\allbinary\business\user\commerce\money\tax\components\TaxData::jclinit();

