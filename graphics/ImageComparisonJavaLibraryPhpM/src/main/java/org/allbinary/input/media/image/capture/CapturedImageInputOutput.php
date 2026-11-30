<?php
// Generated Code Do Not Modify
namespace org\allbinary\input\media\image\capture;

class CapturedImageInputOutput extends \java\lang\Object_ implements \org\allbinary\media\image\io\ImageIOInterface {
    public $logUtil = null;
    public static $jci_CapturedImageInputOutput = false;

    public static function jclinit() {
        if (self::$jci_CapturedImageInputOutput) {
            return;
        }
        self::$jci_CapturedImageInputOutput = true;
    }

    public function initFields_CapturedImageInputOutput() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }

    public function jinit_CapturedImageInputOutput_0() {
        $this->jinit_Object_0();
        $this->initFields_CapturedImageInputOutput();
        return $this;
    }
    public function save_1($frame) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $capturedBufferedImageCacheable = ((\org\allbinary\input\media\image\capture\CapturedBufferedImagesCacheSingleton::getInstance_0())->get_1($frame));
        $this->logUtil->putF_3((('Saving: ' . \JR::s($capturedBufferedImageCacheable->toString_0()))), $this, $commonStrings->SAVE);
        $this->save_2($capturedBufferedImageCacheable->getBufferedImage_0(), $frame);
    }
    public function save_2($bufferedImage, $frame) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $imageUtil = \org\allbinary\media\image\ImageUtil::getInstance_0();
        $filePathStringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $filePathStringBuffer->append_1(\org\allbinary\input\automation\ImageOutputData::$SAVE_PATH);
        $filePathStringBuffer->append_1(\org\allbinary\logic\java\number\LongUtil::fillIn_1(\JN::toString_0($frame)));
        $filePathStringBuffer->append_1(\org\allbinary\logic\visual\media\MediaDataFactory::getInstance_0()->JPG->getExtension_0());
        $filePath = $filePathStringBuffer->toString_0();
        $this->logUtil->putF_3(((('Image File Path: ' . \JR::s($filePath)) . \JR::s($imageUtil->toString_1($bufferedImage)))), $this, $commonStrings->SAVE);
        $imagePersistanceUtil = \org\allbinary\media\image\ImagePersistanceUtil::getInstance_0();
        $imagePersistanceUtil->saveWithImageIO_2($filePath, $bufferedImage);
    }
}

\org\allbinary\input\media\image\capture\CapturedImageInputOutput::jclinit();

