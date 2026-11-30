<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file;

class FileUtil2 extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $streamUtil = null;
    public static $jci_FileUtil2 = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_FileUtil2) {
            return;
        }
        self::$jci_FileUtil2 = true;
        self::$instance = (new \org\allbinary\logic\io\file\FileUtil2())->jinit_FileUtil2_0();
    }

    public function initFields_FileUtil2() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->streamUtil = \org\allbinary\logic\io\StreamUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_FileUtil2_0() {
        $this->jinit_Object_0();
        $this->initFields_FileUtil2();
        return $this;
    }
    public function loadFileAsList_3($file, $max, $byteArray1) {
        $inputStream = null;
        try {
            $inputStream = \org\allbinary\logic\io\AbFileInputStream::createFromAbFile_1($file);
        } catch (\Throwable $jxN70927) {
            $jcN70927 = \JR::caught($jxN70927);
            if (($jcN70927 instanceof \java\lang\Exception)) {
                $e = $jcN70927;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->ADD, $e);
            } else {
                throw $jxN70927;
            }
        }
        return \org\allbinary\logic\io\file\SimpleFileUtil::getInstance_0()->loadFileAsList_3($inputStream, $max, $byteArray1);
    }
}

\org\allbinary\logic\io\file\FileUtil2::jclinit();

