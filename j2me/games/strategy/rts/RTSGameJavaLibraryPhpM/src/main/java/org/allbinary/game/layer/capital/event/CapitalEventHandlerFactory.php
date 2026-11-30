<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\layer\capital\event;

class CapitalEventHandlerFactory extends \java\lang\Object_ {
    public static $jci_CapitalEventHandlerFactory = false;
    public static $capitalEventHandlerArray = null;

    public static function jclinit() {
        if (self::$jci_CapitalEventHandlerFactory) {
            return;
        }
        self::$jci_CapitalEventHandlerFactory = true;
        self::$capitalEventHandlerArray = \JR::newArray(10, null);
        $index = \JR::i32(\count(self::$capitalEventHandlerArray) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            self::$capitalEventHandlerArray[$index] = (new \org\allbinary\game\layer\capital\event\CapitalEventHandler())->jinit_CapitalEventHandler_0();
        }
    }

    public function initFields_CapitalEventHandlerFactory() {
        return $this;
    }

    public function jinit_CapitalEventHandlerFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_CapitalEventHandlerFactory();
        return $this;
    }
    
    public static function getInstance_1($groupInterface) {
        $groupId = $groupInterface->getGroupId_0();
        return self::$capitalEventHandlerArray[$groupId];
    }
    public static function removeAll_0() {
        $index = \JR::i32(\count(self::$capitalEventHandlerArray) - 1);
        for (; ($index >= 0); $index = \JR::i32($index - 1)) {
            self::$capitalEventHandlerArray[$index]->removeAllListeners_0();
        }
    }
}

\org\allbinary\game\layer\capital\event\CapitalEventHandlerFactory::jclinit();

