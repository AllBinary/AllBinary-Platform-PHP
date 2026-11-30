<?php
// Generated Code Do Not Modify
namespace org\allbinary\game\commands;

class GameCommandsFactory extends \java\lang\Object_ {
    public $TOGGLE_FULLSCREEN = null;
    public $TOGGLE_KEYBOARD = null;
    public $SET_MENU_DISPLAYABLE = null;
    public $APPLICATION_UPDATE = null;
    public $DISPLAY_ABOUT = null;
    public $OPEN_WEB_URL = null;
    public $CLOSE_OPTIONS = null;
    public $DISPLAY_OPTIONS = null;
    public $START_TRACE = null;
    public $STOP_TRACE = null;
    public $DEFAULT_OPTIONS = null;
    public $SHOW_GAME_CANVAS = null;
    public $CLOSE_AND_SHOW_GAME_CANVAS = null;
    public $QUIT_COMMAND = null;
    public $RESTART_COMMAND = null;
    public $DISPLAY_SAVE_FORM = null;
    public $SAVE = null;
    public $DISPLAY_LOAD_FORM = null;
    public $LOAD_FILE = null;
    public $DELETE_FILE = null;
    public $EXIT_COMMAND = null;
    public $EXIT_WITHOUT_PROGRESS_COMMAND = null;
    public $START_COMMAND = null;
    public $CONTINUE_COMMAND = null;
    public $SELECT_COMMAND = null;
    public $FEATURE_UPDATE = null;
    public $BUY_COMMAND = null;
    public static $jci_GameCommandsFactory = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GameCommandsFactory) {
            return;
        }
        self::$jci_GameCommandsFactory = true;
        self::$instance = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_GameCommandsFactory() {
        $this->TOGGLE_FULLSCREEN = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Toggle FullScreen', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        $this->TOGGLE_KEYBOARD = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Keyboard', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        $this->SET_MENU_DISPLAYABLE = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Set Menu Displayable', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        $this->APPLICATION_UPDATE = (new \javax\microedition\lcdui\Command())->jinit_Command_4(\org\allbinary\string\CommonStrings::getInstance_0()->UPDATE, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        $this->DISPLAY_ABOUT = (new \javax\microedition\lcdui\Command())->jinit_Command_4(\org\allbinary\graphics\displayable\CanvasStrings::getInstance_0()->ABOUT, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 2);
        $this->OPEN_WEB_URL = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Open Web URL', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 2);
        $this->CLOSE_OPTIONS = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Back', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        $this->DISPLAY_OPTIONS = (new \javax\microedition\lcdui\Command())->jinit_Command_4(\org\allbinary\graphics\displayable\CanvasStrings::getInstance_0()->OPTIONS, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 2);
        $this->START_TRACE = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Start Trace', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        $this->STOP_TRACE = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Stop Trace', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        $this->DEFAULT_OPTIONS = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Default', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        $this->SHOW_GAME_CANVAS = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Back to Game', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        $this->CLOSE_AND_SHOW_GAME_CANVAS = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Back', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        $this->QUIT_COMMAND = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Quit', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$STOP, 1);
        $this->RESTART_COMMAND = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Restart', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 0);
        $this->DISPLAY_SAVE_FORM = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Save To', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 3);
        $this->SAVE = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Save', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 3);
        $this->DISPLAY_LOAD_FORM = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Load', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 3);
        $this->LOAD_FILE = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Load File', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 3);
        $this->DELETE_FILE = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Delete File', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        $this->EXIT_COMMAND = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Exit', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$EXIT, 2);
        $this->EXIT_WITHOUT_PROGRESS_COMMAND = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Exit Without Progress', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$EXIT, 2);
        $this->START_COMMAND = (new \javax\microedition\lcdui\Command())->jinit_Command_4(\org\allbinary\string\CommonStrings::getInstance_0()->START, \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        $this->CONTINUE_COMMAND = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Continue', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        $this->SELECT_COMMAND = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Select', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        $this->FEATURE_UPDATE = (new \javax\microedition\lcdui\Command())->jinit_Command_4('Feature Update', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        $this->BUY_COMMAND = (new \javax\microedition\lcdui\Command())->jinit_Command_4('BUY', \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING, \javax\microedition\lcdui\Command::$SCREEN, 1);
        return $this;
    }
    public static function getInstance_0() {
        if ((\JR::same(self::$instance, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$instance = (new \org\allbinary\game\commands\GameCommandsFactory())->jinit_GameCommandsFactory_0();
        }
        return self::$instance;
    }
    public function jinit_GameCommandsFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GameCommandsFactory();
        return $this;
    }
}

\org\allbinary\game\commands\GameCommandsFactory::jclinit();

