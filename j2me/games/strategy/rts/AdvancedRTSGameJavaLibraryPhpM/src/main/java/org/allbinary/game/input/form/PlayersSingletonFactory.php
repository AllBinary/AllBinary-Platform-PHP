<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\input\form;

class PlayersSingletonFactory extends \java\lang\Object_ {
    public static $jci_PlayersSingletonFactory = false;
    public static $total = 0;

    public static function jclinit() {
        if (self::$jci_PlayersSingletonFactory) {
            return;
        }
        self::$jci_PlayersSingletonFactory = true;
    }

    public function initFields_PlayersSingletonFactory() {
        return $this;
    }

    public function jinit_PlayersSingletonFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_PlayersSingletonFactory();
        return $this;
    }
}

\org\allbinary\game\input\form\PlayersSingletonFactory::jclinit();

