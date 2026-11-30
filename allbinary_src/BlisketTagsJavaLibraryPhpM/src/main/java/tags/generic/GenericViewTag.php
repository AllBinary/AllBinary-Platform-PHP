<?php
// Generated Code Do Not Modify
namespace tags\generic;

class GenericViewTag extends \tags\TransformTag {
    public $logUtil = null;
    public $output = null;
    public $file = null;
    public static $jci_GenericViewTag = false;

    public static function jclinit() {
        if (self::$jci_GenericViewTag) {
            return;
        }
        self::$jci_GenericViewTag = true;
    }

    public function initFields_GenericViewTag() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_GenericViewTag_0() {
        $this->jinit_TransformTag_0();
        $this->initFields_GenericViewTag();
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->JSPTAG)) {
            $this->logUtil->putF_3($this->commonStrings->START, $this, $this->commonStrings->CONSTRUCTOR);
        }
        return $this;
    }
    public function setOutput_1($value) {
        $this->output = $value;
        $this->getPropertiesHashMap_0()->put_2(\org\allbinary\logic\io\InputOutputTypeData::getInstance_0()->NAME, $this->output);
    }
    public function setFile_1($value) {
        $this->file = $value;
        $this->getPropertiesHashMap_0()->put_2(\org\allbinary\logic\io\InputOutputTypeData::getInstance_0()->FILE, $this->file);
    }
}

\tags\generic\GenericViewTag::jclinit();

