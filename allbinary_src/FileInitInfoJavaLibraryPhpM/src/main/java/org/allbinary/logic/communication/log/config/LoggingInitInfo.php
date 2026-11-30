<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log\config;

class LoggingInitInfo extends \java\lang\Object_ {
    public static $jci_LoggingInitInfo = false;
    public static $INITFILENAME = 'logConfig.xml';
    public static $PACKAGE = null;
    public static $logConfigInfoList = null;
    public static $hasRead = false;

    public static function jclinit() {
        if (self::$jci_LoggingInitInfo) {
            return;
        }
        self::$jci_LoggingInitInfo = true;
        self::$PACKAGE = \org\allbinary\globals\PATH_GLOBALS::getInstance_0()->INIT_PATH;
    }

    public function initFields_LoggingInitInfo() {
        return $this;
    }
    public function jinit_LoggingInitInfo_0() {
        $this->jinit_Object_0();
        $this->initFields_LoggingInitInfo();
        return $this;
    }
    public static function getDoc_0() {
        $path = (\JR::s(\org\allbinary\globals\URLGLOBALS::getWebappPath_0()) . \JR::s(self::$PACKAGE));
        $FILEABPATH = (new \org\allbinary\logic\io\path\AbPath())->jinit_AbPath_2($path, self::$INITFILENAME);
        $file = \org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1($FILEABPATH);
        $document = \org\allbinary\data\tree\dom\document\DomDocumentHelper::create_1((new \org\allbinary\logic\io\AbFileLocalInputStream())->jinit_AbFileLocalInputStream_1($file));
        return $document;
    }
    public static function write_0() {
        try {
            self::$hasRead = false;
        } catch (\Throwable $jxN71322) {
            $jcN71322 = \JR::caught($jxN71322);
            if (($jcN71322 instanceof \java\lang\Exception)) {
                $e = $jcN71322;
            throw \JR::t($e);
            } else {
                throw $jxN71322;
            }
        }
    }
    public static function read_0() {
        try {
            $document = \org\allbinary\logic\communication\log\config\LoggingInitInfo::getDoc_0();
            $logConfigsNodeList = $document->getElementsByTagName_1(\org\allbinary\logic\communication\log\config\LogConfigsData::getInstance_0()->NAME);
            $logConfigsNode = $logConfigsNodeList->item_1(0);
            $logConfigNodeVector = \org\allbinary\data\tree\dom\DomSearchHelper::getAllNodes_2(\org\allbinary\logic\communication\log\config\LogConfigData::getInstance_0()->NAME, $logConfigsNode->getChildNodes_0());
            self::$logConfigInfoList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
            $size = $logConfigNodeVector->size_0();
            $i = 0;
            for (; ($i < $size); $i = \JR::i32($i + 1)) {
                $node = $logConfigNodeVector->get_1($i);
                $logConfigInfo = (new \org\allbinary\logic\communication\log\config\LogConfig())->jinit_LogConfig_1($node);
                self::$logConfigInfoList->add_1($logConfigInfo);
            }
        } catch (\Throwable $jxN71454) {
            $jcN71454 = \JR::caught($jxN71454);
            if (($jcN71454 instanceof \java\lang\Exception)) {
                $e = $jcN71454;
            throw \JR::t($e);
            } else {
                throw $jxN71454;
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
        } catch (\Throwable $jxN72416) {
            $jcN72416 = \JR::caught($jxN72416);
            if (($jcN72416 instanceof \java\lang\Exception)) {
                $e = $jcN72416;
            return false;
            } else {
                throw $jxN72416;
            }
        }
    }
    public static function set_1($logConfigInfoVector) {
        self::$logConfigInfoList = $logConfigInfoVector;
    }
    public static function get_0() {
        \org\allbinary\logic\communication\log\config\LoggingInitInfo::updateIfNeeded_0();
        return self::$logConfigInfoList;
    }
    public static function getTypeNameList_0() {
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
            $document = \org\allbinary\logic\communication\log\config\LoggingInitInfo::getDoc_0();
            return \org\allbinary\data\tree\dom\document\XmlDocumentHelper::toString_1($document);
        } catch (\Throwable $jxN73610) {
            $jcN73610 = \JR::caught($jxN73610);
            if (($jcN73610 instanceof \java\lang\Exception)) {
                $e = $jcN73610;
            return 'Error';
            } else {
                throw $jxN73610;
            }
        }
    }
}

\org\allbinary\logic\communication\log\config\LoggingInitInfo::jclinit();

