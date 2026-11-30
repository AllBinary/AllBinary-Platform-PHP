<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\generic;

class GenericProfileCaptureWorkerFactory extends \java\lang\Object_ {
    public static $jci_GenericProfileCaptureWorkerFactory = false;

    public static function jclinit() {
        if (self::$jci_GenericProfileCaptureWorkerFactory) {
            return;
        }
        self::$jci_GenericProfileCaptureWorkerFactory = true;
    }

    public function initFields_GenericProfileCaptureWorkerFactory() {
        return $this;
    }
    public function jinit_GenericProfileCaptureWorkerFactory_0() {
        $this->jinit_Object_0();
        $this->initFields_GenericProfileCaptureWorkerFactory();
        return $this;
    }
    public static function getInstance_1($genericProfile) {
        $vector = $genericProfile->getGenericProfileDataWorkerTypeVector_0();
        $size = $vector->size_0();
        $index = 0;
        for (; ($index < $size); $index = \JR::i32($index + 1)) {
            $genericProfileDataWorkerType = $vector->get_1($index);
            if ((\JR::same($genericProfileDataWorkerType, \org\allbinary\input\automation\module\generic\configuration\profile\GenericProfileDataWorkerType::$SCREEN_CAPTURE))) {
                return (new \org\allbinary\input\media\image\capture\ScreenCaptureImagesWorker())->jinit_ScreenCaptureImagesWorker_0();
            } else if ((\JR::same($genericProfileDataWorkerType, \org\allbinary\input\automation\module\generic\configuration\profile\GenericProfileDataWorkerType::$SAVED_CAPTURE))) {
                return (new \org\allbinary\input\automation\module\generic\SavedCaptureImagesWorker())->jinit_SavedCaptureImagesWorker_1($genericProfileDataWorkerType);
            }
        }
        throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('No CaptureWorkerInterface specified in GenericProfile'));
    }
}

\org\allbinary\input\automation\module\generic\GenericProfileCaptureWorkerFactory::jclinit();

