<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http\request;

class HttpRequestUtil extends \java\lang\Object_ {
    public static $jci_HttpRequestUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_HttpRequestUtil) {
            return;
        }
        self::$jci_HttpRequestUtil = true;
        self::$instance = (new \org\allbinary\logic\communication\http\request\HttpRequestUtil())->jinit_HttpRequestUtil_0();
    }

    public function initFields_HttpRequestUtil() {
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_HttpRequestUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_HttpRequestUtil();
        return $this;
    }
    public function getLastSeparatorIndex_1($requestPath) {
        $beginIndex = \JS::lastIndexOf_1($requestPath, \org\allbinary\logic\io\path\AbPathData::getInstance_0()->SEPARATOR);
        if (($beginIndex < 0)) {
            $beginIndex = \JS::lastIndexOf_1($requestPath, "\\");
        }
        return $beginIndex;
    }
    public function generateFileName_1($requestPath) {
        $beginIndex = $this->getLastSeparatorIndex_1($requestPath);
        if (($beginIndex < 0)) {
            return $requestPath;
        } else {
            return \JS::substring_1($requestPath, \JR::i32($beginIndex + 1));
        }
    }
}

\org\allbinary\logic\communication\http\request\HttpRequestUtil::jclinit();

