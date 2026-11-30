<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class StreamUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_StreamUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_StreamUtil) {
            return;
        }
        self::$jci_StreamUtil = true;
        self::$instance = (new \org\allbinary\logic\io\StreamUtil())->jinit_StreamUtil_0();
    }

    public function initFields_StreamUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_StreamUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_StreamUtil();
        return $this;
    }
    public function get_3($inputStream, $outputStream, $buffer) {
        $len = 0;
        while (true) {
            $len = $inputStream->read_3($buffer, 0, \count($buffer));
            if (($len != -1)) {
            } else {
                break;
            }
            $outputStream->write_3($buffer, 0, $len);
        }
        return $outputStream;
    }
    public function getByteArray_3($inputStream, $outputStream2, $byteArray) {
        $outputStream = $outputStream2;
        try {
            $this->get_3($inputStream, $outputStream, $byteArray);
            return $outputStream->toByteArray_0();
        } catch (\Throwable $jxN69237) {
            $jcN69237 = \JR::caught($jxN69237);
            if (($jcN69237 instanceof \java\lang\Exception)) {
                $e = $jcN69237;
            throw \JR::t($e);
            } else {
                throw $jxN69237;
            }
        } finally {
            $this->close_1($outputStream);
        }
    }
    public function close_1($closeable) {
        try {
            if (($closeable !== null)) {
                $closeable->close_0();
            }
            return true;
        } catch (\Throwable $jxN69509) {
            $jcN69509 = \JR::caught($jxN69509);
            if (($jcN69509 instanceof \java\lang\Exception)) {
                $e = $jcN69509;
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->put_4($commonStrings->EXCEPTION, $this, $commonStrings->CLOSE, $e);
            return false;
            } else {
                throw $jxN69509;
            }
        }
    }
}

\org\allbinary\logic\io\StreamUtil::jclinit();

