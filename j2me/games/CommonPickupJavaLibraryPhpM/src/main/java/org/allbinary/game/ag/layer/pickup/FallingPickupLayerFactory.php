<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\ag\layer\pickup;

class FallingPickupLayerFactory extends \java\lang\Object_ implements \org\allbinary\layer\AllBinaryLayerFactoryInterface {
    public static $jci_FallingPickupLayerFactory = false;

    public static function jclinit() {
        if (self::$jci_FallingPickupLayerFactory) {
            return;
        }
        self::$jci_FallingPickupLayerFactory = true;
    }

    public function initFields_FallingPickupLayerFactory() {
        return $this;
    }

    public function jinit_FallingPickupLayerFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_FallingPickupLayerFactory();
        return $this;
    }
    public function getInstance_0() {
        return (new \org\allbinary\game\ag\layer\pickup\FallingPickupLayer())->jinit_FallingPickupLayer_1(\org\allbinary\game\multiplayer\layer\RemoteInfo::$REMOTE_INFO);
    }
}

\org\allbinary\game\ag\layer\pickup\FallingPickupLayerFactory::jclinit();

