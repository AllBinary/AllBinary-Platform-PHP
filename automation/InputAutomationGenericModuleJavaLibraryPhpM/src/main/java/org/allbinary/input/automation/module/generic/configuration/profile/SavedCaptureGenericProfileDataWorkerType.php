<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\automation\module\generic\configuration\profile;

class SavedCaptureGenericProfileDataWorkerType extends \org\allbinary\input\automation\module\generic\configuration\profile\GenericProfileDataWorkerType {
    public $path = null;
    public $lastFrame = 0;
    public static $jci_SavedCaptureGenericProfileDataWorkerType = false;
    public static $SAVED_CAPTURE = null;

    public static function jclinit() {
        if (self::$jci_SavedCaptureGenericProfileDataWorkerType) {
            return;
        }
        self::$jci_SavedCaptureGenericProfileDataWorkerType = true;
        self::$SAVED_CAPTURE = (new \org\allbinary\input\automation\module\generic\configuration\profile\SavedCaptureGenericProfileDataWorkerType())->jinit_SavedCaptureGenericProfileDataWorkerType_3(('Saved ' . \JR::s(\org\allbinary\input\media\image\InputImageType::$CAPTURE->getName_0())), "c:\\share\\captures\\2\\", 100);
    }

    public function initFields_SavedCaptureGenericProfileDataWorkerType() {
        return $this;
    }
    public function jinit_SavedCaptureGenericProfileDataWorkerType_3($name, $path, $lastFrame) {
        $this->jinit_GenericProfileDataWorkerType_1($name);
        $this->initFields_SavedCaptureGenericProfileDataWorkerType();
        $this->setPath_1($path);
        $this->setLastFrame_1($lastFrame);
        return $this;
    }
    public function getPath_0() {
        return $this->path;
    }
    public function setPath_1($path) {
        $this->path = $path;
    }
    public function getLastFrame_0() {
        return $this->lastFrame;
    }
    public function setLastFrame_1($lastFrame) {
        $this->lastFrame = $lastFrame;
    }
}

\org\allbinary\input\automation\module\generic\configuration\profile\SavedCaptureGenericProfileDataWorkerType::jclinit();

