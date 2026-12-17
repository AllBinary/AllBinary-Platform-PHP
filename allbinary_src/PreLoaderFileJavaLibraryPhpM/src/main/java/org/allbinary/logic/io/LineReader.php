<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class LineReader extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $fileName = null;
    public $string = null;
    public $index = 0;
    public $idFile = null;
    public $idData = null;
    public static $jci_LineReader = false;

    public static function jclinit() {
        if (self::$jci_LineReader) {
            return;
        }
        self::$jci_LineReader = true;
    }

    public function initFields_LineReader() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->index = 0;
        return $this;
    }
    public function jinit_LineReader_1($fileName) {
        $this->jinit_Object_0();
        $this->initFields_LineReader();
        try {
            $bytes = \JR::newArray(100000, 0);
            $this->fileName = $fileName;
            $this->idFile = (new \org\allbinary\logic\io\AbFileInputStream())->jinit_AbFileInputStream_1($fileName);
            $this->idFile->read_1($bytes);
            $this->string = \JR::newString($bytes);
        } catch (\Throwable $jxN69282) {
            $jcN69282 = \JR::caught($jxN69282);
            if (($jcN69282 instanceof \java\lang\Exception)) {
                $e = $jcN69282;
            $this->logUtil->put_4(('File: ' . \JR::s($fileName)), $this, 'LineReader', $e);
            {
            }
            } else {
                throw $jxN69282;
            }
        }
        return $this;
    }
    public function hasNext_0() {
        try {
            $nextIndex = \JS::indexOf_2($this->string, \org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE, $this->index);
            if (($nextIndex == -1)) {
                return false;
            }
            return true;
        } catch (\Throwable $jxN69635) {
            $jcN69635 = \JR::caught($jxN69635);
            if (($jcN69635 instanceof \java\lang\Exception)) {
                $e = $jcN69635;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'hasNext', $e);
            {
            }
            return false;
            } else {
                throw $jxN69635;
            }
        }
    }
    public function next_0() {
        try {
            $nextIndex = \JS::indexOf_2($this->string, \org\allbinary\string\CommonSeps::getInstance_0()->NEW_LINE, $this->index);
            if (($nextIndex == -1)) {
                throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('next() should have been called first'));
            }
            $temp = \JS::substring_2($this->string, $this->index, $nextIndex);
            $this->index = \JR::i32($nextIndex + 1);
            return $temp;
        } catch (\Throwable $jxN69910) {
            $jcN69910 = \JR::caught($jxN69910);
            if (($jcN69910 instanceof \java\lang\Exception)) {
                $e = $jcN69910;
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'next', $e);
            {
            }
            throw \JR::t($e);
            } else {
                throw $jxN69910;
            }
        }
    }
}

\org\allbinary\logic\io\LineReader::jclinit();

