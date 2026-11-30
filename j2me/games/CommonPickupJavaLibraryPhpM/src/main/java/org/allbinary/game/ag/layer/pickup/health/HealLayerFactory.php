<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\pickup\health;

class HealLayerFactory extends \java\lang\Object_ implements \org\allbinary\layer\AllBinaryLayerFactoryInterface {
    public static $jci_HealLayerFactory = false;

    public static function jclinit() {
        if (self::$jci_HealLayerFactory) {
            return;
        }
        self::$jci_HealLayerFactory = true;
    }

    public function initFields_HealLayerFactory() {
        return $this;
    }

    public function jinit_HealLayerFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_HealLayerFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\game\ag\layer\pickup\health\HealLayer())->jinit_HealLayer_0();
    }
}

\org\allbinary\game\ag\layer\pickup\health\HealLayerFactory::jclinit();

