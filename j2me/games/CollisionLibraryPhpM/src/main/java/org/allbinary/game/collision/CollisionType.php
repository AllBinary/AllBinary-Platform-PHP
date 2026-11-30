<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\collision;

class CollisionType extends \java\lang\Object_ {
    public $name = null;
    public static $jci_CollisionType = false;

    public static function jclinit() {
        if (self::$jci_CollisionType) {
            return;
        }
        self::$jci_CollisionType = true;
    }

    public function initFields_CollisionType() {
        return $this;
    }
    public function jinit_CollisionType_1($name) {
        $this->jinit_Object_0();
        $this->initFields_CollisionType();
        $this->name = $name;
        return $this;
    }
    public function toString_0() {
        return $this->name;
    }
}

\org\allbinary\game\collision\CollisionType::jclinit();

