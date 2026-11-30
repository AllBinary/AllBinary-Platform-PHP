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
        } catch (\Throwable $jxN71843) {
            $jcN71843 = \JR::caught($jxN71843);
            if (($jcN71843 instanceof \java\lang\Exception)) {
                $e = $jcN71843;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADERERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4('error', 'InitInfo', 'set()', $e);
            }
            } else {
                throw $jxN71843;
            }
        }
    }
    public function set_1($hashMap) {
        try {
            $this->testing = $hashMap->get_1($this->TESTING);
            $this->mainPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($hashMap->get_1($this->MAINPATH), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
            $this->testHtmlPath = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($hashMap->get_1($this->TESTHTMLPATH), \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING);
        } catch (\Throwable $jxN72468) {
            $jcN72468 = \JR::caught($jxN72468);
            if (($jcN72468 instanceof \java\lang\Exception)) {
                $e = $jcN72468;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADERERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4('error', 'InitInfo', 'set()', $e);
            }
            } else {
                throw $jxN72468;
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
        } catch (\Throwable $jxN72929) {
            $jcN72929 = \JR::caught($jxN72929);
            if (($jcN72929 instanceof \java\lang\Exception)) {
                $e = $jcN72929;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADERERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4('error', 'InitInfo', 'set()', $e);
            }
            return;
            } else {
                throw $jxN72929;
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
        } catch (\Throwable $jxN73311) {
            $jcN73311 = \JR::caught($jxN73311);
            if (($jcN73311 instanceof \java\lang\Exception)) {
                $e = $jcN73311;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADERERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4('error', 'InitInfo', 'updateIfNeeded()', $e);
            }
            return;
            } else {
                throw $jxN73311;
            }
        }
    }
    public function isTesting_0() {
        try {
            $this->updateIfNeeded_0();
            return \org\allbinary\logic\java\bool\BooleanUtil::getInstance_0()->getFromString_1($this->testing);
        } catch (\Throwable $jxN73557) {
            $jcN73557 = \JR::caught($jxN73557);
            if (($jcN73557 instanceof \java\lang\Exception)) {
                $e = $jcN73557;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->PRELOADERERROR)) {
                \org\allbinary\logic\communication\log\PreLogUtil::putOE_4('error', 'InitInfo', 'updateIfNeeded()', $e);
            }
            return false;
            } else {
                throw $jxN73557;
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

