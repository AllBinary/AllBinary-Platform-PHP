<?php
// Generated Code Do Not Modify
namespace org\allbinary\view;

class CenterStaticViewPositionFactory extends \java\lang\Object_ {
    public static $jci_CenterStaticViewPositionFactory = false;

    public static function jclinit() {
        if (self::$jci_CenterStaticViewPositionFactory) {
            return;
        }
        self::$jci_CenterStaticViewPositionFactory = true;
    }

    public function initFields_CenterStaticViewPositionFactory() {
        return $this;
    }
    public function jinit_CenterStaticViewPositionFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CenterStaticViewPositionFactory();
        return $this;
    }
    public function getInstance_1($z) {
        $displayInfoSingleton = \org\allbinary\graphics\displayable\DisplayInfoSingleton::getInstance_0();
        return (new \org\allbinary\view\StaticViewPosition())->jinit_StaticViewPosition_3((\JR::shr($displayInfoSingleton->getLastWidth_0(), 1)), (\JR::shr($displayInfoSingleton->getLastHeight_0(), 1)), $z);
    }
}

\org\allbinary\view\CenterStaticViewPositionFactory::jclinit();

