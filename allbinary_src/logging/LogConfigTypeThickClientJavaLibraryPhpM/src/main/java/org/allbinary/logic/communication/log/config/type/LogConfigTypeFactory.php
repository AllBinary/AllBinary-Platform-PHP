<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log\config\type;

class LogConfigTypeFactory extends \java\lang\Object_ {
    public $NO_DESCRIPTION = null;
    public $OS = null;
    public $FACTORYERROR = null;
    public $FILE = null;
    public $FILEERROR = null;
    public $IDLOGGING = null;
    public $REPLACE = null;
    public $REPLACE_INFO = null;
    public $REPLACEERROR = null;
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
        $this->FILE = (new \org\allbinary\logic\communication\log\config\type\LogConfigType())->jinit_LogConfigType_2('File', $this->NO_DESCRIPTION);
        $this->FILEERROR = (new \org\allbinary\logic\communication\log\config\type\LogConfigType())->jinit_LogConfigType_2('File Error', $this->NO_DESCRIPTION);
        $this->IDLOGGING = (new \org\allbinary\logic\communication\log\config\type\LogConfigType())->jinit_LogConfigType_2('ID Logging', $this->NO_DESCRIPTION);
        $this->REPLACE = (new \org\allbinary\logic\communication\log\config\type\LogConfigType())->jinit_LogConfigType_2('Replace', $this->NO_DESCRIPTION);
        $this->REPLACE_INFO = (new \org\allbinary\logic\communication\log\config\type\LogConfigType())->jinit_LogConfigType_2('Replace Info', $this->NO_DESCRIPTION);
        $this->REPLACEERROR = (new \org\allbinary\logic\communication\log\config\type\LogConfigType())->jinit_LogConfigType_2('Replace Error', $this->NO_DESCRIPTION);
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

