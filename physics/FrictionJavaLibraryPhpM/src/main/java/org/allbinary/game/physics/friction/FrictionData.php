<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\physics\friction;

class FrictionData extends \java\lang\Object_ {
    public static $jci_FrictionData = false;
    public static $FRICTION_DENOMINATOR = 100;

    public static function jclinit() {
        if (self::$jci_FrictionData) {
            return;
        }
        self::$jci_FrictionData = true;
    }

    public function initFields_FrictionData() {
        return $this;
    }
    public function jinit_FrictionData_0() {
        $this->jinit_Object_0();
        $this->initFields_FrictionData();
        return $this;
    }
    public static function getFrictionDenominator_0() {
        return self::$FRICTION_DENOMINATOR;
    }
}

\org\allbinary\game\physics\friction\FrictionData::jclinit();

