<?php
// Generated Code Do Not Modify
namespace org\allbinary\business\init;

class InitInfo extends \java\lang\Object_ {
    public $TESTING = null;
    public $MAINPATH = null;
    public $TESTHTMLPATH = null;
    public $testing = null;
    public $mainPath = null;
    public $testHtmlPath = null;
    public $hasRead = false;
    public static $jci_InitInfo = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_InitInfo) {
            return;
        }
        self::$jci_InitInfo = true;
        self::$instance = (new \org\allbinary\business\init\InitInfo())->jinit_InitInfo_0();
    }

    public function initFields_InitInfo() {
        $this->TESTING = 'TESTING';
        $this->MAINPATH = 'MAINPATH';
        $this->TESTHTMLPATH = 'TESTHTMLPATH';
        $this->testing = null;
        $this->mainPath = null;
        $this->testHtmlPath = null;
        $this->hasRead = false;
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_InitInfo_0() {
        $this->jinit_Object_0();
        $this->initFields_InitInfo();
        return $this;
    }
    public function set_0() {
        try {
            $initInfoEntity = (new \org\allbinary\business\init\InitInfoEntity())->jinit_InitInfoEntity_0();
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADER)) {
                \org\allbinary\logic\communication\log\PreLogUtil::put_3('created entity', 'InitInfo', 'set()');
            }
            if ((!$initInfoEntity->is_0())) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADER)) {
                    \org\allbinary\logic\communication\log\PreLogUtil::put_3('adding', 'InitInfo', 'set()');
                }
                $initInfoEntity->add_0();
            } else {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADER)) {
                    \org\allbinary\logic\communication\log\PreLogUtil::put_3('update', 'InitInfo', 'set()');
                }
                $initInfoEntity->update_0();
            }
            $this->hasRead = false;
        } catch (\Throwable $jxN71896) {
            $jcN71896 = \JR::caught($jxN71896);
            if (($jcN71896 instanceof \java\lang\Exception)) {
                $e = $jcN71896;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADERERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4('error', 'InitInfo', 'set()', $e);
            }
            } else {
                throw $jxN71896;
            }
        }
    }
    public function set_1($hashMap) {
        try {
            $this->testing = $hashMap->get_1($this->TESTING);
            $this->mainPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($hashMap->get_1($this->MAINPATH), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            $this->testHtmlPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($hashMap->get_1($this->TESTHTMLPATH), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        } catch (\Throwable $jxN72521) {
            $jcN72521 = \JR::caught($jxN72521);
            if (($jcN72521 instanceof \java\lang\Exception)) {
                $e = $jcN72521;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADERERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4('error', 'InitInfo', 'set()', $e);
            }
            } else {
                throw $jxN72521;
            }
        }
    }
    public function get_0() {
        try {
            $this->testing = null;
            $this->mainPath = null;
            $this->testHtmlPath = null;
            $initInfoEntity = (new \org\allbinary\business\init\InitInfoEntity())->jinit_InitInfoEntity_0();
            $initInfoEntity->get_0();
        } catch (\Throwable $jxN72982) {
            $jcN72982 = \JR::caught($jxN72982);
            if (($jcN72982 instanceof \java\lang\Exception)) {
                $e = $jcN72982;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADERERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4('error', 'InitInfo', 'set()', $e);
            }
            return;
            } else {
                throw $jxN72982;
            }
        }
    }
    public function setHasRead_1($value) {
        $this->hasRead = $value;
    }
    public function updateIfNeeded_0() {
        try {
            if ((!$this->hasRead)) {
                $this->hasRead = true;
                $this->get_0();
            }
        } catch (\Throwable $jxN73364) {
            $jcN73364 = \JR::caught($jxN73364);
            if (($jcN73364 instanceof \java\lang\Exception)) {
                $e = $jcN73364;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADERERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4('error', 'InitInfo', 'updateIfNeeded()', $e);
            }
            return;
            } else {
                throw $jxN73364;
            }
        }
    }
    public function isTesting_0() {
        try {
            $this->updateIfNeeded_0();
            return \org\allbinary\logic\java\bool\BooleanUtil::getInstance_0()->getFromString_1($this->testing);
        } catch (\Throwable $jxN73610) {
            $jcN73610 = \JR::caught($jxN73610);
            if (($jcN73610 instanceof \java\lang\Exception)) {
                $e = $jcN73610;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADERERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4('error', 'InitInfo', 'updateIfNeeded()', $e);
            }
            return false;
            } else {
                throw $jxN73610;
            }
        }
    }
    public function getTesting_0() {
        $this->updateIfNeeded_0();
        return $this->testing;
    }
    public function getTestHtmlPath_0() {
        $this->updateIfNeeded_0();
        if (($this->testHtmlPath !== null)) {
            return $this->testHtmlPath->toString_0();
        } else {
            return null;
        }
    }
    public function getMainPath_0() {
        $this->updateIfNeeded_0();
        if (($this->mainPath !== null)) {
            return $this->mainPath->toString_0();
        } else {
            return null;
        }
    }
    public function setTesting_1($value) {
        $this->testing = $value;
    }
    public function setTestHtmlPath_1($value) {
        $this->testHtmlPath = $value;
    }
    public function setMainPath_1($value) {
        $this->mainPath = $value;
    }
    public function isMainPathValid_1($abPath) {
        return true;
    }
    public function isTestHtmlPathValid_1($abPath) {
        return true;
    }
    public function isTestingValid_1($testing) {
        return \org\allbinary\logic\java\bool\BooleanUtil::getInstance_0()->isStringBoolean_1($testing);
    }
    public function toHashMap_0() {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $hashMap->put_2($this->TESTING, $this->getTesting_0());
        $hashMap->put_2($this->MAINPATH, $this->getMainPath_0());
        $hashMap->put_2($this->TESTHTMLPATH, $this->getTestHtmlPath_0());
        return $hashMap;
    }
}

\org\allbinary\business\init\InitInfo::jclinit();

