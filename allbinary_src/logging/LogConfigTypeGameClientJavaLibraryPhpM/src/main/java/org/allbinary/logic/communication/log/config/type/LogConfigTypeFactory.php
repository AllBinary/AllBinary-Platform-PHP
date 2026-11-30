<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log\config\type;

class LogConfigTypeFactory extends \java\lang\Object_ {
    public $NO_DESCRIPTION = null;
    public $OS = null;
    public $FACTORYERROR = null;
    public static $jci_LogConfigTypeFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_LogConfigTypeFactory) {
            return;
        }
        self::$jci_LogConfigTypeFactory = true;
        self::$instance = (new \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory())->jinit_LogConfigTypeFactory_0();
    }

    public function initFields_LogConfigTypeFactory() {
        $this->NO_DESCRIPTION = 'No Description';
        $this->OS = (new \org\allbinary\logic\communication\log\config\type\LogConfigType())->jinit_LogConfigType_2('Operating System', $this->NO_DESCRIPTION);
        $this->FACTORYERROR = (new \org\allbinary\logic\communication\log\config\type\LogConfigType())->jinit_LogConfigType_2('Factory Error', $this->NO_DESCRIPTION);
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_LogConfigTypeFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_LogConfigTypeFactory();
        \org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING->add_1($this->OS);
        \org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING->add_1($this->FACTORYERROR);
        return $this;
    }
}

\org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::jclinit();

