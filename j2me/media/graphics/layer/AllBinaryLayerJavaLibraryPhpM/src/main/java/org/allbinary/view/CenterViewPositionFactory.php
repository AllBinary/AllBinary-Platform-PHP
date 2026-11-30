<?php
// Generated Code Do Not Modify
namespace org\allbinary\view;

class CenterViewPositionFactory extends \org\allbinary\view\CenterStaticViewPositionFactory {
    public static $jci_CenterViewPositionFactory = false;

    public static function jclinit() {
        if (self::$jci_CenterViewPositionFactory) {
            return;
        }
        self::$jci_CenterViewPositionFactory = true;
    }

    public function initFields_CenterViewPositionFactory() {
        return $this;
    }

    public function jinit_CenterViewPositionFactory_0() {
        $this->jinit_CenterStaticViewPositionFactory_0();
        $this->initFields_CenterViewPositionFactory();
        return $this;
    }
}

\org\allbinary\view\CenterViewPositionFactory::jclinit();

