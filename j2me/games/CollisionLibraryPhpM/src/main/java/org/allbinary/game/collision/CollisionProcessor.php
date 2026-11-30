<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\collision;

class CollisionProcessor extends \java\lang\Object_ {
    public static $jci_CollisionProcessor = false;

    public static function jclinit() {
        if (self::$jci_CollisionProcessor) {
            return;
        }
        self::$jci_CollisionProcessor = true;
    }

    public function initFields_CollisionProcessor() {
        return $this;
    }

    public function jinit_CollisionProcessor_0() {
        $this->jinit_Object_0();
        $this->initFields_CollisionProcessor();
        return $this;
    }
    public function isCollision_2($myLayer, $myLayer2) {
        return false;
    }
}

\org\allbinary\game\collision\CollisionProcessor::jclinit();

