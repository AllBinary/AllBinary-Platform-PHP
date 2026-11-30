<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\j2me;

class GraphicsException extends \java\lang\Exception {
    public $logUtil = null;
    public $guiLog = null;
    public static $jci_GraphicsException = false;

    public static function jclinit() {
        if (self::$jci_GraphicsException) {
            return;
        }
        self::$jci_GraphicsException = true;
    }

    public function initFields_GraphicsException() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->guiLog = \org\allbinary\logic\communication\log\GuiLog::getInstance_0();
        return $this;
    }
    public function jinit_GraphicsException_3_String_Any_String($msg, $obj, $method) {
        $this->jinit_Exception_1($msg);
        $this->initFields_GraphicsException();
        try {
            $this->guiLog->showDialog_1($msg);
            $this->logUtil->put_4($msg, $obj, $method, $this);
        } catch (\Throwable $jxN67550) {
            $jcN67550 = \JR::caught($jxN67550);
            if (($jcN67550 instanceof \java\lang\Exception)) {
                $e = $jcN67550;
            } else {
                throw $jxN67550;
            }
        }
        return $this;
    }
    public function jinit_GraphicsException_3_String_String_String($msg, $className, $method) {
        $this->jinit_Exception_1($msg);
        $this->initFields_GraphicsException();
        try {
            $this->guiLog->showDialog_1($msg);
            $this->logUtil->put_4($msg, $className, $method, $this);
        } catch (\Throwable $jxN67768) {
            $jcN67768 = \JR::caught($jxN67768);
            if (($jcN67768 instanceof \java\lang\Exception)) {
                $e = $jcN67768;
            } else {
                throw $jxN67768;
            }
        }
        return $this;
    }
    public function jinit_GraphicsException_3($a1, $a2, $a3) {
        if (\JR::isStr($a1) && \JR::isStr($a2) && \JR::isStr($a3)) {
            return $this->jinit_GraphicsException_3_String_String_String($a1, $a2, $a3);
        }
        if (\JR::isStr($a1) && \JR::isStr($a3)) {
            return $this->jinit_GraphicsException_3_String_Any_String($a1, $a2, $a3);
        }
        return $this->jinit_GraphicsException_3_String_String_String($a1, $a2, $a3);
    }
}

\org\allbinary\graphics\j2me\GraphicsException::jclinit();

