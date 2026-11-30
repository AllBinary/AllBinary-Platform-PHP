<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\pickup;

class IconLayerFactory extends \java\lang\Object_ {
    public static $jci_IconLayerFactory = false;

    public static function jclinit() {
        if (self::$jci_IconLayerFactory) {
            return;
        }
        self::$jci_IconLayerFactory = true;
    }

    public function initFields_IconLayerFactory() {
        return $this;
    }

    public function jinit_IconLayerFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_IconLayerFactory();
        return $this;
    }
    public static function getInstance_3($animationInterface, $width, $height) {
        return (new \org\allbinary\game\layer\pickup\IconLayer())->jinit_IconLayer_3($animationInterface, $width, $height);
    }
}

\org\allbinary\game\layer\pickup\IconLayerFactory::jclinit();

