<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\log;

class GuiLog extends \java\lang\Object_ {
    public $logFormatUtil = null;
    public $commonStrings = null;
    public static $jci_GuiLog = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_GuiLog) {
            return;
        }
        self::$jci_GuiLog = true;
        self::$instance = (new \org\allbinary\logic\communication\log\GuiLog())->jinit_GuiLog_0();
    }

    public function initFields_GuiLog() {
        $this->logFormatUtil = \org\allbinary\logic\communication\log\LogFormatUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_GuiLog_0() {
        $this->jinit_Object_0();
        $this->initFields_GuiLog();
        return $this;
    }
    public function showDialog_1($msg) {
        $error = (new \org\allbinary\logic\communication\log\JDialog())->jinit_JDialog_0();
        $size = \JR::i32(\JS::length_0($msg) * 9);
        $x = $size;
        if (($x > 550)) {
            $x = 550;
        }
        $error->getContentPane_0()->setLayout_1((new \org\allbinary\logic\communication\log\GridLayout())->jinit_GridLayout_2(1, 1));
        if (($size > 255)) {
            $y = 550;
            $error->setSize_2($x, $y);
            $error->getContentPane_0()->add_1((new \javax\swing\JScrollPane())->jinit_JScrollPane_1((new \javax\swing\JTextArea())->jinit_JTextArea_1($msg)));
        } else if (($size > 0)) {
            $y = 50;
            $error->setSize_2($x, $y);
            $error->getContentPane_0()->add_1((new \javax\swing\JScrollPane())->jinit_JScrollPane_1((new \javax\swing\JLabel())->jinit_JLabel_1($msg)));
        }
        $error->show_0();
    }
    public function put_3_String_Any_String($specialMessage, $anyType, $functionName) {
        return $this->put_4($specialMessage, $anyType, $functionName, null);
    }
    public function put_4_String_Any_String_Exception($specialMessage, $anyType, $functionName, $exception) {
        try {
            $data = $this->logFormatUtil->get_4($specialMessage, \JR::getClass($anyType)->getName_0(), $functionName, $exception);
            $this->showDialog_1($data);
            \java\lang\System::$out->println_1($data);
            return $data;
        } catch (\Throwable $jxN68887) {
            $jcN68887 = \JR::caught($jxN68887);
            if (($jcN68887 instanceof \java\lang\Exception)) {
                $e = $jcN68887;
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($this->commonStrings->EXCEPTION, $this, 'put', $e);
            return 'Logging Error';
            } else {
                throw $jxN68887;
            }
        }
    }
    public function put_3_String_String_String($specialMessage, $className, $functionName) {
        return $this->put_4($specialMessage, $className, $functionName, null);
    }
    public function put_4_String_String_String_Exception($specialMessage, $className, $functionName, $exception) {
        try {
            $data = $this->logFormatUtil->get_4($specialMessage, $className, $functionName, $exception);
            $this->showDialog_1($data);
            \java\lang\System::$out->println_1($data);
            return $data;
        } catch (\Throwable $jxN69408) {
            $jcN69408 = \JR::caught($jxN69408);
            if (($jcN69408 instanceof \java\lang\Exception)) {
                $e = $jcN69408;
            \org\allbinary\logic\communication\log\PreLogUtil::putOE_4($this->commonStrings->EXCEPTION, $this, 'put', $e);
            return 'Logging Error';
            } else {
                throw $jxN69408;
            }
        }
    }
    public function put_3($a1, $a2, $a3) {
        if (\JR::isStr($a1) && \JR::isStr($a2) && \JR::isStr($a3)) {
            return $this->put_3_String_String_String($a1, $a2, $a3);
        }
        if (\JR::isStr($a1) && \JR::isStr($a3)) {
            return $this->put_3_String_Any_String($a1, $a2, $a3);
        }
        return $this->put_3_String_String_String($a1, $a2, $a3);
    }
    public function put_4($a1, $a2, $a3, $a4) {
        if (\JR::isStr($a1) && \JR::isStr($a2) && \JR::isStr($a3) && \JR::isA($a4, 'Exception')) {
            return $this->put_4_String_String_String_Exception($a1, $a2, $a3, $a4);
        }
        if (\JR::isStr($a1) && \JR::isStr($a3) && \JR::isA($a4, 'Exception')) {
            return $this->put_4_String_Any_String_Exception($a1, $a2, $a3, $a4);
        }
        return $this->put_4_String_String_String_Exception($a1, $a2, $a3, $a4);
    }
}

\org\allbinary\logic\communication\log\GuiLog::jclinit();

