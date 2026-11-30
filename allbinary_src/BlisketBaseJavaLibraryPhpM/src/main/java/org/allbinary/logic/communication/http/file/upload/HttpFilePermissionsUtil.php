<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http\file\upload;

class HttpFilePermissionsUtil extends \java\lang\Object_ {
    public static $jci_HttpFilePermissionsUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_HttpFilePermissionsUtil) {
            return;
        }
        self::$jci_HttpFilePermissionsUtil = true;
        self::$instance = (new \org\allbinary\logic\communication\http\file\upload\HttpFilePermissionsUtil())->jinit_HttpFilePermissionsUtil_0();
    }

    public function initFields_HttpFilePermissionsUtil() {
        return $this;
    }

    public function jinit_HttpFilePermissionsUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_HttpFilePermissionsUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function create_1($path) {
        $file = \org\allbinary\logic\io\file\AbFile::createAbFileFromAbPath_1($path);
        if ((!$file->isFile_0())) {
            $file->createNewFile_0();
        }
    }
}

\org\allbinary\logic\communication\http\file\upload\HttpFilePermissionsUtil::jclinit();

