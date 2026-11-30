<?php
// Generated Code Do Not Modify
namespace org\allbinary\log;

class LOGGING extends \java\lang\Object_ {
    public $name = null;
    public static $jci_LOGGING = false;
    public static $logging = null;
    public static $GRAPHICSPAINT = null;
    public static $GRAPHICSCREATION = null;
    public static $GRAPHICSDELETION = null;
    public static $LOADINGERROR = null;
    public static $MENUEVENT = null;
    public static $MOUSEEVENT = null;
    public static $KEYEVENT = null;
    public static $ACTIONEVENT = null;
    public static $ADJUSTMENTEVENT = null;
    public static $COMPONENTEVENT = null;
    public static $CONTAINEREVENT = null;
    public static $FOCUSEVENT = null;
    public static $HIERARCHYEVENT = null;
    public static $INPUTEVENT = null;
    public static $INVOCATIONEVENT = null;
    public static $ITEMEVENT = null;
    public static $PAINTEVENT = null;
    public static $TEXTEVENT = null;
    public static $WINDOWEVENT = null;

    public static function jclinit() {
        if (self::$jci_LOGGING) {
            return;
        }
        self::$jci_LOGGING = true;
        self::$logging = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        self::$GRAPHICSPAINT = (new \org\allbinary\log\LOGGING())->jinit_LOGGING_1('Graphics Paint');
        self::$GRAPHICSCREATION = (new \org\allbinary\log\LOGGING())->jinit_LOGGING_1('Graphics Creation');
        self::$GRAPHICSDELETION = (new \org\allbinary\log\LOGGING())->jinit_LOGGING_1('Graphics Deletion');
        self::$LOADINGERROR = (new \org\allbinary\log\LOGGING())->jinit_LOGGING_1('Loading Error');
        self::$MENUEVENT = (new \org\allbinary\log\LOGGING())->jinit_LOGGING_1('Menu Action Event');
        self::$MOUSEEVENT = (new \org\allbinary\log\LOGGING())->jinit_LOGGING_1('Mouse Action Event');
        self::$KEYEVENT = (new \org\allbinary\log\LOGGING())->jinit_LOGGING_1('Keyboard Action Event');
        self::$ACTIONEVENT = (new \org\allbinary\log\LOGGING())->jinit_LOGGING_1('Action Event');
        self::$ADJUSTMENTEVENT = (new \org\allbinary\log\LOGGING())->jinit_LOGGING_1('Adjustment Action Event');
        self::$COMPONENTEVENT = (new \org\allbinary\log\LOGGING())->jinit_LOGGING_1('Component Action Event');
        self::$CONTAINEREVENT = (new \org\allbinary\log\LOGGING())->jinit_LOGGING_1('Container Action Event');
        self::$FOCUSEVENT = (new \org\allbinary\log\LOGGING())->jinit_LOGGING_1('Focus Action Event');
        self::$HIERARCHYEVENT = (new \org\allbinary\log\LOGGING())->jinit_LOGGING_1('Hierarchy Action Event');
        self::$INPUTEVENT = (new \org\allbinary\log\LOGGING())->jinit_LOGGING_1('Input Action Event');
        self::$INVOCATIONEVENT = (new \org\allbinary\log\LOGGING())->jinit_LOGGING_1('Invocation Action Event');
        self::$ITEMEVENT = (new \org\allbinary\log\LOGGING())->jinit_LOGGING_1('Item Action Event');
        self::$PAINTEVENT = (new \org\allbinary\log\LOGGING())->jinit_LOGGING_1('Paint Action Event');
        self::$TEXTEVENT = (new \org\allbinary\log\LOGGING())->jinit_LOGGING_1('Text Action Event');
        self::$WINDOWEVENT = (new \org\allbinary\log\LOGGING())->jinit_LOGGING_1('Window Action Event');
    }

    public function initFields_LOGGING() {
        return $this;
    }
    public function jinit_LOGGING_1($value) {
        $this->jinit_Object_0();
        $this->initFields_LOGGING();
        $this->name = $value;
        self::$logging->add_1($value);
        return $this;
    }
    public static function contains_1($logType) {
        return \JV::contains_1(self::$logging, $logType->toString_0());
    }
    public function toString_0() {
        return $this->name;
    }
}

\org\allbinary\log\LOGGING::jclinit();

