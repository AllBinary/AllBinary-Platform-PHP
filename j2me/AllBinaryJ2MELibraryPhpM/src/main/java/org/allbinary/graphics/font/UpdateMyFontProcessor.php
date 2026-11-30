<?php
// Generated Code Do Not Modify
namespace org\allbinary\graphics\font;

class UpdateMyFontProcessor extends \org\allbinary\graphics\font\MyFontProcessor {
    public $updateMeasurementProcessor = null;
    public static $jci_UpdateMyFontProcessor = false;

    public static function jclinit() {
        if (self::$jci_UpdateMyFontProcessor) {
            return;
        }
        self::$jci_UpdateMyFontProcessor = true;
    }

    public function initFields_UpdateMyFontProcessor() {
        return $this;
    }
    public function jinit_UpdateMyFontProcessor_1($keyValueDrawCharArray) {
        $this->jinit_MyFontProcessor_0();
        $this->initFields_UpdateMyFontProcessor();
        $this->updateMeasurementProcessor = $keyValueDrawCharArray;
        return $this;
    }
    public function process_1($graphics) {
        $this->updateMeasurementProcessor->updateMeasurement_1($graphics);
    }
}

\org\allbinary\graphics\font\UpdateMyFontProcessor::jclinit();

