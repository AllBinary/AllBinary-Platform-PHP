<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\physics;

class FrictionProperties extends \java\lang\Object_ {
    public static $jci_FrictionProperties = false;

    public static function jclinit() {
        if (self::$jci_FrictionProperties) {
            return;
        }
        self::$jci_FrictionProperties = true;
    }

    public function initFields_FrictionProperties() {
        return $this;
    }
    public function jinit_FrictionProperties_0() {
        $this->jinit_Object_0();
        $this->initFields_FrictionProperties();
        return $this;
    }
    public function friction_2($velocityProperties, $nominator) {
        \org\allbinary\game\physics\velocity\DragVelocityBehavior::$instance->reduce_3($velocityProperties, $nominator, \org\allbinary\game\physics\friction\FrictionData::getFrictionDenominator_0());
    }
}

\org\allbinary\game\physics\FrictionProperties::jclinit();

