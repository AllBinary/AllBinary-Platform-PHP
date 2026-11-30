<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\resource;

class ResourceUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_ResourceUtil = false;
    public static $classLoader = null;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ResourceUtil) {
            return;
        }
        self::$jci_ResourceUtil = true;
        self::$classLoader = \org\allbinary\logic\NullUtil::getInstance_0()->NULL_OBJECT;
        self::$instance = (new \org\allbinary\data\resource\ResourceUtil())->jinit_ResourceUtil_0();
    }

    public function initFields_ResourceUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_ResourceUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_ResourceUtil();
        return $this;
    }
    public function setLoadingPaths_2($path, $ext) {
        $this->logUtil->putF_3(\org\allbinary\string\CommonStrings::getInstance_0()->NOT_IMPLEMENTED, $this, 'setLoadingPaths');
    }
    public function setClassLoader_1($classLoader) {
        $this->logUtil->putF_3((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Resource Loader: ')->append_1(\JR::getClass($classLoader)->getName_0())->toString_0(), $this, 'setClassLoader');
        self::$classLoader = $classLoader;
    }
    public function getResourceAsStream_1($resource) {
        $inputStream = $this->getResourceAsStreamAtStart_2($resource, 2);
        if (($inputStream === null)) {
            $inputStream = $this->getResourceAsStreamAtStart_2($resource, 1);
            if (($inputStream === null)) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1('Unable to obtain: ')->append_1($resource)->toString_0()));
            }
        }
        return $inputStream;
    }
    public function getResourceAsStreamAtStart_2($resource, $startIndex) {
        $commonSeps = \org\allbinary\string\CommonSeps::getInstance_0();
        $index = \JS::indexOf_1($resource, $commonSeps->COLON);
        $resourcePath = \JS::substring_1($resource, \JR::i32($index + $startIndex));
        $inputStream = \JR::getClass($resource)->getResourceAsStream_1($resourcePath);
        if (($inputStream !== null)) {
            return $inputStream;
        }
        $classLoader = self::$classLoader;
        $inputStream = $classLoader->getResourceAsStream_1($resourcePath);
        if (($inputStream !== null)) {
            return $inputStream;
        }
        $inputStream = \java\lang\Thread::currentThread_0()->getContextClassLoader_0()->getResourceAsStream_1($resourcePath);
        if (($inputStream !== null)) {
            return $inputStream;
        }
        return $inputStream;
    }
    public function addResource_2($resource, $value) {
    }
}

\org\allbinary\data\resource\ResourceUtil::jclinit();

