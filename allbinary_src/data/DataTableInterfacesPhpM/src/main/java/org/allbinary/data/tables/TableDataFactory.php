<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\tables;

class TableDataFactory extends \java\lang\Object_ {
    public $INTEGER_MAX_VALUE_STRING = null;
    public $ZERO_STRING = null;
    public static $jci_TableDataFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_TableDataFactory) {
            return;
        }
        self::$jci_TableDataFactory = true;
        self::$instance = (new \org\allbinary\data\tables\TableDataFactory())->jinit_TableDataFactory_0();
    }

    public function initFields_TableDataFactory() {
        $this->INTEGER_MAX_VALUE_STRING = \java\lang\Integer::toString_1(\java\lang\Integer::$MAX_VALUE);
        $this->ZERO_STRING = \org\allbinary\string\CommonPhoneStrings::getInstance_0()->ZERO;
        return $this;
    }

    public function jinit_TableDataFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_TableDataFactory();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
}

\org\allbinary\data\tables\TableDataFactory::jclinit();

