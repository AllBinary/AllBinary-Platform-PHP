<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\io;

class SmallInsert extends \java\lang\Object_ {
    public $logUtil = null;
    public $commonStrings = null;
    public $fileName = null;
    public $string = null;
    public static $jci_SmallInsert = false;

    public static function jclinit() {
        if (self::$jci_SmallInsert) {
            return;
        }
        self::$jci_SmallInsert = true;
    }

    public function initFields_SmallInsert() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_SmallInsert_1($fileName) {
        $this->jinit_Object_0();
        $this->initFields_SmallInsert();
        $this->fileName = $fileName;
        $this->string = \org\allbinary\logic\io\file\AbFileSystem::getInstance_0()->readAsString_1($fileName);
        return $this;
    }
    public function atBeginning_1($text) {
        try {
            $idFile = (new \java\io\FileOutputStream())->jinit_FileOutputStream_1($this->fileName);
            $idOutData = (new \java\io\DataOutputStream())->jinit_DataOutputStream_1($idFile);
            $idOutData->writeBytes_1((\JR::s($text) . \JR::s($this->string)));
            return true;
        } catch (\Throwable $jxN69212) {
            $jcN69212 = \JR::caught($jxN69212);
            if (($jcN69212 instanceof \java\lang\Exception)) {
                $e = $jcN69212;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->IDLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'insertAtBeginning', $e);
            }
            return false;
            } else {
                throw $jxN69212;
            }
        }
    }
    public function after_2($text, $after) {
        try {
            $index = \JS::indexOf_1($this->string, $after);
            if (($index < 0)) {
                \java\lang\System::$out->println_1(((('No such start: ' . \JR::s($after)) . ' in: ') . \JR::s($this->string)));
                return false;
            }
            $index = \JR::i32($index + \JS::length_0($after));
            $start = \JS::substring_2($this->string, 0, $index);
            $end = \JS::substring_2($this->string, \JR::i32($index + 1), \JS::length_0($this->string));
            $idFile = (new \java\io\FileOutputStream())->jinit_FileOutputStream_1($this->fileName);
            $idOutData = (new \java\io\DataOutputStream())->jinit_DataOutputStream_1($idFile);
            $idOutData->writeBytes_1(((\JR::s($start) . \JR::s($text)) . \JR::s($end)));
            $idOutData->close_0();
            $idFile->close_0();
            return true;
        } catch (\Throwable $jxN69593) {
            $jcN69593 = \JR::caught($jxN69593);
            if (($jcN69593 instanceof \java\lang\Exception)) {
                $e = $jcN69593;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->IDLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'after', $e);
            }
            return false;
            } else {
                throw $jxN69593;
            }
        }
    }
    public function atEnd_1($text) {
        try {
            $idFile = (new \java\io\FileOutputStream())->jinit_FileOutputStream_1($this->fileName);
            $idOutData = (new \java\io\DataOutputStream())->jinit_DataOutputStream_1($idFile);
            $idOutData->writeBytes_1((\JR::s($this->string) . \JR::s($text)));
            return true;
        } catch (\Throwable $jxN70395) {
            $jcN70395 = \JR::caught($jxN70395);
            if (($jcN70395 instanceof \java\lang\Exception)) {
                $e = $jcN70395;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->IDLOGGING)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'insertAtEnd', $e);
            }
            return false;
            } else {
                throw $jxN70395;
            }
        }
    }
}

\org\allbinary\logic\io\SmallInsert::jclinit();

