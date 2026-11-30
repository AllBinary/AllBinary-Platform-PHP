<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class ModelViewProjection extends \java\lang\Object_ {
    public static $jci_ModelViewProjection = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ModelViewProjection) {
            return;
        }
        self::$jci_ModelViewProjection = true;
        self::$instance = (new \org\allbinary\graphics\opengles\shader\ModelViewProjection())->jinit_ModelViewProjection_0();
    }

    public function initFields_ModelViewProjection() {
        return $this;
    }

    public function jinit_ModelViewProjection_0() {
        $this->jinit_Object_0();
        $this->initFields_ModelViewProjection();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function get_0() {
        return \org\allbinary\logic\NullUtil::getInstance_0()->NULL_FLOAT_ARRAY;
    }
}

\org\allbinary\graphics\opengles\shader\ModelViewProjection::jclinit();

