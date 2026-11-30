<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\physics\velocity;

class NoDragVelocityBehavior extends \org\allbinary\game\physics\velocity\VelocityBehaviorBase {
    public static $jci_NoDragVelocityBehavior = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_NoDragVelocityBehavior) {
            return;
        }
        self::$jci_NoDragVelocityBehavior = true;
        self::$instance = (new \org\allbinary\game\physics\velocity\NoDragVelocityBehavior())->jinit_NoDragVelocityBehavior_0();
    }

    public function initFields_NoDragVelocityBehavior() {
        return $this;
    }

    public function jinit_NoDragVelocityBehavior_0() {
        $this->jinit_VelocityBehaviorBase_0();
        $this->initFields_NoDragVelocityBehavior();
        return $this;
    }
}

\org\allbinary\game\physics\velocity\NoDragVelocityBehavior::jclinit();

