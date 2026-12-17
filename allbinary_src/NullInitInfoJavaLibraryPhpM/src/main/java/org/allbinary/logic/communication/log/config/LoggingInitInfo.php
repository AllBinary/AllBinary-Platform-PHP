<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log\config;

class LoggingInitInfo extends \java\lang\Object_ {
    public static $jci_LoggingInitInfo = false;
    public static $logConfigInfoList = null;
    public static $hasRead = false;

    public static function jclinit() {
        if (self::$jci_LoggingInitInfo) {
            return;
        }
        self::$jci_LoggingInitInfo = true;
    }

    public function initFields_LoggingInitInfo() {
        return $this;
    }
    public function jinit_LoggingInitInfo_0() {
        $this->jinit_Object_0();
        $this->initFields_LoggingInitInfo();
        return $this;
    }
    public static function write_0() {
        try {
            self::$hasRead = false;
        } catch (\Throwable $jxN66949) {
            $jcN66949 = \JR::caught($jxN66949);
            if (($jcN66949 instanceof \java\lang\Exception)) {
                $e = $jcN66949;
            throw \JR::t($e);
            } else {
                throw $jxN66949;
            }
        }
    }
    public static function read_0() {
        try {
        } catch (\Throwable $jxN67085) {
            $jcN67085 = \JR::caught($jxN67085);
            if (($jcN67085 instanceof \java\lang\Exception)) {
                $e = $jcN67085;
            throw \JR::t($e);
            } else {
                throw $jxN67085;
            }
        }
    }
    public static function setHasRead_1($value) {
        self::$hasRead = $value;
    }
    public static function updateIfNeeded_0() {
        if ((!self::$hasRead)) {
            \org\allbinary\logic\communication\log\config\LoggingInitInfo::read_0();
            self::$hasRead = true;
            if ((self::$logConfigInfoList === null)) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Read Failed'));
            }
        }
    }
    public function isValid_0() {
        try {
            return true;
        } catch (\Throwable $jxN67447) {
            $jcN67447 = \JR::caught($jxN67447);
            if (($jcN67447 instanceof \java\lang\Exception)) {
                $e = $jcN67447;
            return false;
            } else {
                throw $jxN67447;
            }
        }
    }
    public static function set_1($logConfigInfoList) {
        self::$logConfigInfoList = $logConfigInfoList;
    }
    public static function get_0() {
        \org\allbinary\logic\communication\log\config\LoggingInitInfo::updateIfNeeded_0();
        return self::$logConfigInfoList;
    }
    public static function getTypeList_0() {
        \org\allbinary\logic\communication\log\config\LoggingInitInfo::updateIfNeeded_0();
        $allLogTypeVector = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        $size = self::$logConfigInfoList->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $logConfigInfo = self::$logConfigInfoList->objectArray[$index];
            $logTypeVector = $logConfigInfo->getTypeVector_0();
            if ($logConfigInfo->isEnabled_0()) {
                $allLogTypeVector->addAllList_1($logTypeVector);
            }
        }
        return $allLogTypeVector;
    }
    public function getNumberOfLogConfigs_0() {
        return self::$logConfigInfoList->size_0();
    }
    public function toString_0() {
        try {
            return null;
        } catch (\Throwable $jxN68217) {
            $jcN68217 = \JR::caught($jxN68217);
            if (($jcN68217 instanceof \java\lang\Exception)) {
                $e = $jcN68217;
            return 'Error';
            } else {
                throw $jxN68217;
            }
        }
    }
}

\org\allbinary\logic\communication\log\config\LoggingInitInfo::jclinit();

