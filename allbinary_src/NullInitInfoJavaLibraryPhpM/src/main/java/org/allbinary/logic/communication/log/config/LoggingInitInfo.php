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
        } catch (\Throwable $jxN66834) {
            $jcN66834 = \JR::caught($jxN66834);
            if (($jcN66834 instanceof \java\lang\Exception)) {
                $e = $jcN66834;
            throw \JR::t($e);
            } else {
                throw $jxN66834;
            }
        }
    }
    public static function read_0() {
        try {
        } catch (\Throwable $jxN66970) {
            $jcN66970 = \JR::caught($jxN66970);
            if (($jcN66970 instanceof \java\lang\Exception)) {
                $e = $jcN66970;
            throw \JR::t($e);
            } else {
                throw $jxN66970;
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
        } catch (\Throwable $jxN67332) {
            $jcN67332 = \JR::caught($jxN67332);
            if (($jcN67332 instanceof \java\lang\Exception)) {
                $e = $jcN67332;
            return false;
            } else {
                throw $jxN67332;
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
        } catch (\Throwable $jxN68102) {
            $jcN68102 = \JR::caught($jxN68102);
            if (($jcN68102 instanceof \java\lang\Exception)) {
                $e = $jcN68102;
            return 'Error';
            } else {
                throw $jxN68102;
            }
        }
    }
}

\org\allbinary\logic\communication\log\config\LoggingInitInfo::jclinit();

