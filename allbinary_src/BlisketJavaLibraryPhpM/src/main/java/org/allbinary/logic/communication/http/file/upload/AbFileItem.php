<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\communication\http\file\upload;

class AbFileItem extends \java\lang\Object_ implements \org\apache\commons\fileupload\FileItem {
    public $logUtil = null;
    public $commonStrings = null;
    public $name = null;
    public $fieldName = null;
    public $byteArray = null;
    public static $jci_AbFileItem = false;

    public static function jclinit() {
        if (self::$jci_AbFileItem) {
            return;
        }
        self::$jci_AbFileItem = true;
    }

    public function initFields_AbFileItem() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        return $this;
    }
    public function jinit_AbFileItem_3($name, $fieldName, $byteArray) {
        $this->jinit_Object_0();
        $this->initFields_AbFileItem();
        $this->name = $name;
        $this->fieldName = $fieldName;
        $this->byteArray = $byteArray;
        return $this;
    }
    public function getInputStream_0() {
        throw \JR::t((new \java\io\IOException())->jinit_IOException_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function getContentType_0() {
        return null;
    }
    public function getName_0() {
        return $this->name;
    }
    public function isInMemory_0() {
        return true;
    }
    public function getSize_0() {
        return \count($this->byteArray);
    }
    public function get_0() {
        return $this->byteArray;
    }
    public function getString_1($encoding) {
        return \JR::newString($this->byteArray, $encoding);
    }
    public function getString_0() {
        try {
            return \org\apache\commons\fileupload\FileItemUtil::getInstance_0()->getString_1($this->byteArray);
        } catch (\Throwable $jxN72067) {
            $jcN72067 = \JR::caught($jxN72067);
            if (($jcN72067 instanceof \java\lang\Exception)) {
                $e = $jcN72067;
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->HTTPERROR)) {
                $this->logUtil->put_4($this->commonStrings->EXCEPTION, $this, 'getString', $e);
            }
            return \org\allbinary\logic\string\StringUtil::getInstance_0()->EMPTY_STRING;
            } else {
                throw $jxN72067;
            }
        }
    }
    public function write_1_File($file) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function write_1_AbFile($file) {
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function delete_0() {
        \org\allbinary\logic\communication\log\ForcedLogUtil::log_2($this->commonStrings->NOT_IMPLEMENTED, 'delete()');
    }
    public function getFieldName_0() {
        return $this->fieldName;
    }
    public function setFieldName_1($name) {
        $this->fieldName = $name;
    }
    public function isFormField_0() {
        if (\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($this->fieldName)) {
            return false;
        } else {
            return true;
        }
    }
    public function setFormField_1($state) {
    }
    public function getOutputStream_0() {
        throw \JR::t((new \java\io\IOException())->jinit_IOException_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function getHeaders_0() {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function setHeaders_1($fih) {
        throw \JR::t((new \java\lang\RuntimeException())->jinit_RuntimeException_1($this->commonStrings->NOT_IMPLEMENTED));
    }
    public function write_1($a1) {
        if (\JR::isA($a1, 'File')) {
            return $this->write_1_File($a1);
        }
        if (\JR::isA($a1, 'AbFile')) {
            return $this->write_1_AbFile($a1);
        }
        return $this->write_1_File($a1);
    }
}

\org\allbinary\logic\communication\http\file\upload\AbFileItem::jclinit();

