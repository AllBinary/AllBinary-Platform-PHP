<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io\file;

class SimpleFileUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $NULL_WRITER = null;
    public $NULL_READER = null;
    public $commonStrings = null;
    public $nullUtil = null;
    public $streamUtil = null;
    public static $jci_SimpleFileUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_SimpleFileUtil) {
            return;
        }
        self::$jci_SimpleFileUtil = true;
        self::$instance = (new \org\allbinary\logic\io\file\SimpleFileUtil())->jinit_SimpleFileUtil_0();
    }

    public function initFields_SimpleFileUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->NULL_WRITER = \org\allbinary\logic\io\file\SimpleFileUtil::nullWriter_0();
        $this->NULL_READER = \org\allbinary\logic\io\file\SimpleFileUtil::nullReader_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $this->nullUtil = \org\allbinary\logic\NullUtil::getInstance_0();
        $this->streamUtil = \org\allbinary\logic\io\StreamUtil::getInstance_0();
        return $this;
    }

    public function jinit_SimpleFileUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_SimpleFileUtil();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public static function nullOutputStream_0() {
        return \org\allbinary\logic\io\NullOutputStream::$NULL_OUTPUT_STREAM;
    }
    public static function nullWriter_0() {
        return \org\allbinary\logic\io\NullWriter::$NULL_WRITER;
    }
    public static function nullReader_0() {
        return \org\allbinary\logic\io\NullReader::$NULL_READER;
    }
    public function loadFileAsList_3($inputStream, $max, $byteArray1) {
        return $this->loadFileAsListReturnLine_4($inputStream, $max, $byteArray1, 0);
    }
    public function loadFileAsListReturnLine_4($inputStream, $max, $byteArray1, $includeReturnLine) {
        $stringList = (new \org\allbinary\util\BasicArrayListD())->jinit_BasicArrayListD_0();
        if (($inputStream === null)) {
            return $stringList;
        }
        $byteArray = $this->nullUtil->NULL_BYTE_ARRAY;
        try {
            $outputStream2 = (new \java\io\ByteArrayOutputStream())->jinit_ByteArrayOutputStream_1($max);
            $byteArray = $this->streamUtil->getByteArray_3($inputStream, $outputStream2, $byteArray1);
            $this->streamUtil->close_1($inputStream);
        } catch (\Throwable $jxN70674) {
            $jcN70674 = \JR::caught($jxN70674);
            if (($jcN70674 instanceof \java\lang\Exception)) {
                $e = $jcN70674;
            $this->streamUtil->close_1($inputStream);
            $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, $this->commonStrings->ADD, $e);
            } else {
                throw $jxN70674;
            }
        }
        if (($byteArray === null)) {
            return $stringList;
        }
        $size = \count($byteArray);
        $index = 0;
        $startIndex = 0;
        $returnLine = 0;
        while (($index < $size)) {
            $startIndex = $index;
            while ((($index < \JR::i32($size - 1)) && ($byteArray[$index] != \JR::i8(10)))) {
                $index = \JR::i32($index + 1);
            }
            if (($includeReturnLine == 0)) {
                if ((($index > 0) && ($byteArray[\JR::i32($index - 1)] == \JR::i8(13)))) {
                    $returnLine = 1;
                } else {
                    $returnLine = 0;
                }
            }
            $s = \JR::newString($byteArray, $startIndex, (\JR::i32(\JR::i32(\JR::i32($index + $includeReturnLine) - $returnLine) - $startIndex)));
            $stringList->add_1($s);
            $index = \JR::i32($index + 1);
        }
        return $stringList;
    }
    public function createStringFromArrayOfStrings_1($stringArray) {
        $stringMaker = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $size = \count($stringArray);
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $stringMaker->append_1($stringArray[$index]);
        }
        return $stringMaker->toString_0();
    }
}

\org\allbinary\logic\io\file\SimpleFileUtil::jclinit();

