<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\displayable\command;

class MyCommandsFactory extends \java\lang\Object_ {
    public $NO_COMMAND = null;
    public $GAUGE_CHANGE = null;
    public $SET_DISPLAYABLE = null;
    public $PAUSE_COMMAND = null;
    public $RESUME_COMMAND = null;
    public static $jci_MyCommandsFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MyCommandsFactory) {
            return;
        }
        self::$jci_MyCommandsFactory = true;
        self::$instance = (new \org\allbinary\graphics\displayable\command\MyCommandsFactory())->jinit_MyCommandsFactory_0();
    }

    public function initFields_MyCommandsFactory() {
        $this->NO_COMMAND = (new \javax\microedition\lcdui\Command())->jinit_Command_4(\org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, -1, -1);
        $this->GAUGE_CHANGE = (new \javax\microedition\lcdui\Command())->jinit_Command_4('GAUGE_CHANGE', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$ITEM, 1);
        $this->SET_DISPLAYABLE = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Display', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 2);
        $this->PAUSE_COMMAND = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Pause', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 0);
        $this->RESUME_COMMAND = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Resume', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 0);
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_MyCommandsFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_MyCommandsFactory();
        return $this;
    }
}

\org\allbinary\graphics\displayable\command\MyCommandsFactory::jclinit();

