<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\opengles\shader;

class SimpleCompositeShaderUpdater extends \org\allbinary\graphics\opengles\shader\CompositeShaderUpdater {
    public static $jci_SimpleCompositeShaderUpdater = false;

    public static function jclinit() {
        if (self::$jci_SimpleCompositeShaderUpdater) {
            return;
        }
        self::$jci_SimpleCompositeShaderUpdater = true;
    }

    public function initFields_SimpleCompositeShaderUpdater() {
        return $this;
    }
    public function jinit_SimpleCompositeShaderUpdater_4($uniformBlockArray, $uniformArray, $attributeArray, $attributeHandleArray) {
        $this->jinit_CompositeShaderUpdater_4($uniformBlockArray, $uniformArray, $attributeArray, $attributeHandleArray);
        $this->initFields_SimpleCompositeShaderUpdater();
        return $this;
    }
}

\org\allbinary\graphics\opengles\shader\SimpleCompositeShaderUpdater::jclinit();

