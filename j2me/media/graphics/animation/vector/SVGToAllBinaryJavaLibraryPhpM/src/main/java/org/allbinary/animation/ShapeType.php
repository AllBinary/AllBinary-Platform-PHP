<?php
// Generated Code Do Not Modify
namespace org\allbinary\animation;

class ShapeType extends \java\lang\Object_ {
    public $name = null;
    public static $jci_ShapeType = false;

    public static function jclinit() {
        if (self::$jci_ShapeType) {
            return;
        }
        self::$jci_ShapeType = true;
    }

    public function initFields_ShapeType() {
        return $this;
    }
    public function jinit_ShapeType_1($name) {
        $this->jinit_Object_0();
        $this->initFields_ShapeType();
        $this->name = $name;
        return $this;
    }
    public function getName_0() {
        return $this->name;
    }
}

\org\allbinary\animation\ShapeType::jclinit();

