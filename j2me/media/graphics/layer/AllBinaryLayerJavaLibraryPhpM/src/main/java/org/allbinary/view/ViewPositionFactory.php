<?php
// Generated Code Do Not Modify
namespace org\allbinary\view;

class ViewPositionFactory extends \java\lang\Object_ implements \org\allbinary\view\ViewPositionFactoryInterface {
    public static $jci_ViewPositionFactory = false;

    public static function jclinit() {
        if (self::$jci_ViewPositionFactory) {
            return;
        }
        self::$jci_ViewPositionFactory = true;
    }

    public function initFields_ViewPositionFactory() {
        return $this;
    }

    public function jinit_ViewPositionFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_ViewPositionFactory();
        return $this;
    }
    public function getInstance_0() {
        return \org\allbinary\view\ViewPosition::getInstanceD_0();
    }
}

\org\allbinary\view\ViewPositionFactory::jclinit();

