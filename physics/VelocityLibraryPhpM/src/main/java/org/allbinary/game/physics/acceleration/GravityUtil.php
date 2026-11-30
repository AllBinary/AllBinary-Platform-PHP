<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\physics\acceleration;

class GravityUtil extends \java\lang\Object_ {
    public $GAME_GRAVITY_VELOCITY = 0;
    public $MAX_GAME_VELOCITY = 0;
    public static $jci_GravityUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GravityUtil) {
            return;
        }
        self::$jci_GravityUtil = true;
        self::$instance = (new \org\allbinary\game\physics\acceleration\GravityUtil())->jinit_GravityUtil_0();
    }

    public function initFields_GravityUtil() {
        $this->GAME_GRAVITY_VELOCITY = 1800;
        $this->MAX_GAME_VELOCITY = 18000;
        return $this;
    }

    public function jinit_GravityUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_GravityUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function process_2($velocityProperties, $customGravity) {
        $velocityProperties->getVelocityYBasicDecimalP_0()->addint_1($customGravity);
    }
}

\org\allbinary\game\physics\acceleration\GravityUtil::jclinit();

