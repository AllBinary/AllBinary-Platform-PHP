<?php
// Generated Code Do Not Modify
namespace org\allbinary\data\resource;

class ResourceUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $path = null;
    public $ext = null;
    public static $jci_ResourceUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_ResourceUtil) {
            return;
        }
        self::$jci_ResourceUtil = true;
        self::$instance = (new \org\allbinary\data\resource\ResourceUtil())->jinit_ResourceUtil_0();
    }

    public function initFields_ResourceUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->path = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
        $this->ext = \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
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
        $this->path = $path;
        $this->ext = $ext;
    }
    public function setClassLoader_1($classLoader) {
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
        $inputStream = (new \java\io\FileInputStream())->jinit_FileInputStream_1((new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0()->append_1($this->path)->append_1($resource)->append_1($this->ext)->toString_0());
        if (($inputStream !== null)) {
            $byteArray = \JR::newArray($inputStream->available_0(), 0);
            \org\allbinary\logic\io\StreamUtil::getInstance_0()->getByteArray_3($inputStream, (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_0(), $byteArray);
            return (new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1($byteArray);
        }
        return $inputStream;
    }
    public function addResource_2($resource, $value) {
    }
}

\org\allbinary\data\resource\ResourceUtil::jclinit();

