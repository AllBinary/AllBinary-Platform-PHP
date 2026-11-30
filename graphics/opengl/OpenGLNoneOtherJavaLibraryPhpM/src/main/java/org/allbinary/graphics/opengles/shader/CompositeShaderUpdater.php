<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class CompositeShaderUpdater extends \org\allbinary\graphics\opengles\shader\ShaderUpdater {
    public $commonSeps = null;
    public static $jci_CompositeShaderUpdater = false;
    public static $instanceC = null;

    public static function jclinit() {
        if (self::$jci_CompositeShaderUpdater) {
            return;
        }
        self::$jci_CompositeShaderUpdater = true;
        self::$instanceC = (new \org\allbinary\graphics\opengles\shader\CompositeShaderUpdater())->jinit_CompositeShaderUpdater_4(\org\allbinary\logic\string\StringUtil::getInstance_0()->getArrayInstance_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->getArrayInstance_0(), \org\allbinary\logic\string\StringUtil::getInstance_0()->getArrayInstance_0(), \org\allbinary\logic\NullUtil::getInstance_0()->NULL_INT_ARRAY);
    }

    public function initFields_CompositeShaderUpdater() {
        $this->commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instanceC;
    }
    public function jinit_CompositeShaderUpdater_4($uniformBlockArray, $uniformArray, $attributeArray, $attributeHandleArray) {
        $this->jinit_ShaderUpdater_0();
        $this->initFields_CompositeShaderUpdater();
        return $this;
    }
    public function onSurfaceCreated_3($gl, $eglConfig, $programHandle) {
    }
    public function onSurfaceDestroyed_1($gl) {
    }
}

\org\allbinary\graphics\opengles\shader\CompositeShaderUpdater::jclinit();

