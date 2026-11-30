<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\pickup\life;

class LifeLayerFactory extends \java\lang\Object_ implements \org\allbinary\layer\AllBinaryLayerFactoryInterface {
    public static $jci_LifeLayerFactory = false;

    public static function jclinit() {
        if (self::$jci_LifeLayerFactory) {
            return;
        }
        self::$jci_LifeLayerFactory = true;
    }

    public function initFields_LifeLayerFactory() {
        return $this;
    }

    public function jinit_LifeLayerFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_LifeLayerFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\game\ag\layer\pickup\life\LifeLayer())->jinit_LifeLayer_0();
    }
}

\org\allbinary\game\ag\layer\pickup\life\LifeLayerFactory::jclinit();

