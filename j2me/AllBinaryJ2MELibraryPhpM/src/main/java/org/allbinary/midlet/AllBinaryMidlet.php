<?php
// Generated Code Do Not Modify
namespace org\allbinary\midlet;

class AllBinaryMidlet extends \javax\microedition\midlet\MIDlet implements \javax\microedition\lcdui\CommandListener {
    public $logUtil = null;
    public $commonStrings = null;
    public $SET_DISPLAY = null;
    public $SETTING_ = null;
    public $_DISPLAY_ = null;
    public $SETTING_NO_TITLE = null;
    public $hashtable = null;
    public $midletDestroyed = false;
    public static $jci_AllBinaryMidlet = false;
    public static $NULL_ALLBINARY_MIDLET = null;

    public static function jclinit() {
        if (self::$jci_AllBinaryMidlet) {
            return;
        }
        self::$jci_AllBinaryMidlet = true;
        self::$NULL_ALLBINARY_MIDLET = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
    }

    public function initFields_AllBinaryMidlet() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->SET_DISPLAY = 'setDisplay';
        $this->SETTING_ = 'Setting: ';
        $this->_DISPLAY_ = ' Display: ';
        $this->SETTING_NO_TITLE = 'Setting: No Title, Display: ';
        $this->hashtable = \org\allbinary\logic\StdUtil::getInstance_0()->createHashtable_0();
        return $this;
    }
    public static function getNullInstance_0() {
        if ((\JR::same(self::$NULL_ALLBINARY_MIDLET, \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT))) {
            self::$NULL_ALLBINARY_MIDLET = (new \org\allbinary\midlet\AllBinaryMidlet())->jinit_AllBinaryMidlet_0();
        }
        return self::$NULL_ALLBINARY_MIDLET;
    }
    public function jinit_AllBinaryMidlet_0() {
        $this->jinit_MIDlet_0();
        $this->initFields_AllBinaryMidlet();
        $this->logUtil->putF_3($this->commonStrings->CONSTRUCTOR, $this, 'AllBinaryMidlet::AllBinaryMidlet');
        return $this;
    }
    public function setDisplay_1($newDisplay) {
        $title = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        if ((!\JR::same($newDisplay, \javax\microedition\lcdui\NullCanvas::$NULL_CANVAS))) {
            $title = $newDisplay->getTitle_0();
            $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->SETTING_)->append_1($title)->append_1($this->_DISPLAY_)->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($newDisplay))->toString_0(), $this, $this->SET_DISPLAY);
        }
        $display = $this->getDisplay_0();
        $display->setCurrent_1($newDisplay);
    }
    public function getDisplay_0() {
        return \javax\microedition\lcdui\Display::getDisplay_1($this);
    }
    public function getCurrentDisplayable_0() {
        return \javax\microedition\lcdui\Display::getDisplay_1($this)->getCurrent_0();
    }
    public function setDestroyed_1($destroyed) {
        $this->midletDestroyed = $destroyed;
    }
    public function isDestroyed_0() {
        return $this->midletDestroyed;
    }
    public function startApp_0() {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function pauseApp_0() {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2(\org\allbinary\logic\util\event\EventStrings::getInstance_0()->PERFORMANCE_MESSAGE, $this);
    }
    public function destroyAppInRunnable_2($unconditional, $isProgress) {
    }
    public function destroyApp_1($unconditional) {
        $METHOD_NAME = 'AllBinaryMidlet::destroyApp';
        try {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $METHOD_NAME);
            \org\allbinary\logic\communication\log\PreLogUtil::put_3(\org\allbinary\system\Memory::getInfo_0(), $this, $METHOD_NAME);
            $this->setDestroyed_1(true);
        } catch (\Throwable $jxN88059) {
            $jcN88059 = \JR::caught($jxN88059);
            if (($jcN88059 instanceof \java\lang\Exception)) {
                $e = $jcN88059;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $METHOD_NAME, $e);
            } else {
                throw $jxN88059;
            }
        }
    }
    public function setStartStateHashtable_1($hashtable) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->START_LABEL)->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($hashtable))->toString_0(), $this, 'setStartStateHashtable');
        $this->hashtable = $hashtable;
    }
    public function getStartStateHashtable_0() {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1(\org\allbinary\string\CommonLabels::getInstance_0()->START_LABEL)->append_1(\org\allbinary\logic\string\StringUtil::getInstance_0()->toString_1($this->hashtable))->toString_0(), $this, 'getStartStateHashtable');
        return $this->hashtable;
    }
    public function getCurrentStateHashtable_0() {
        $this->logUtil->putF_3($this->commonStrings->START, $this, 'getStateHashtable');
        return \org\allbinary\logic\StdUtil::getInstance_0()->NULL_TABLE;
    }
    public function commandAction_2($command, $displayable) {
    }
}

\org\allbinary\midlet\AllBinaryMidlet::jclinit();

