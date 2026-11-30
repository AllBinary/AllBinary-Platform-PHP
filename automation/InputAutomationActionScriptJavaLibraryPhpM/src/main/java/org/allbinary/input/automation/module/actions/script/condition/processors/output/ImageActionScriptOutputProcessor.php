<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\actions\script\condition\processors\output;

class ImageActionScriptOutputProcessor extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_ImageActionScriptOutputProcessor = false;

    public static function jclinit() {
        if (self::$jci_ImageActionScriptOutputProcessor) {
            return;
        }
        self::$jci_ImageActionScriptOutputProcessor = true;
    }

    public function initFields_ImageActionScriptOutputProcessor() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ImageActionScriptOutputProcessor_0() {
        $this->jinit_Object_0();
        $this->initFields_ImageActionScriptOutputProcessor();
        return $this;
    }
    public static function process_2($imageActionScriptOutputInterface, $frame) {
        $logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $logUtil->putF_3(('Start - Processing at: ' . \JR::s($imageActionScriptOutputInterface->toString_0())), 'ImageActionScriptOutputProcessor', $commonStrings->PROCESS);
        $imageTypes = $imageActionScriptOutputInterface->getImageTypes_0();
        $vector = $imageTypes->getVector_0();
        $size = $vector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $imageType = $vector->get_1($index);
            $imageIOInterface = \org\allbinary\input\media\image\InputImageIOInterfaceFactory::getInstance_1($imageType);
            $imageIOInterface->save_1($frame);
        }
    }
}

\org\allbinary\input\automation\module\actions\script\condition\processors\output\ImageActionScriptOutputProcessor::jclinit();

