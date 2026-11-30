<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison;

class ComparisonImageInputOutput extends \java\lang\Object_ implements \org\allbinary\media\image\io\ImageIOInterface {
    public $logUtil = null;
    public static $jci_ComparisonImageInputOutput = false;
    public static $ROOT_NAME = '_Changed_';

    public static function jclinit() {
        if (self::$jci_ComparisonImageInputOutput) {
            return;
        }
        self::$jci_ComparisonImageInputOutput = true;
    }

    public function initFields_ComparisonImageInputOutput() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public function jinit_ComparisonImageInputOutput_0() {
        $this->jinit_Object_0();
        $this->initFields_ComparisonImageInputOutput();
        return $this;
    }
    public function save_1($frame) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        if (($frame > 0)) {
            $imageComparisonResultFrameCacheable = (\org\allbinary\media\image\comparison\ImageComparisonResultCacheSingleton::getInstance_0())->get_1($frame);
            if (($imageComparisonResultFrameCacheable !== null)) {
                $imageComparisonResult = $imageComparisonResultFrameCacheable->getImageComparisonResult_0();
                $this->save_2($imageComparisonResult, $imageComparisonResultFrameCacheable->getFrame_0());
            } else {
                $this->logUtil->putF_3(('Comparison Results Not Available for Output: ' . \JR::str($frame)), $this, $commonStrings->SAVE);
            }
        } else {
            $this->logUtil->putF_3(('No Comparison Results: for first frame: ' . \JR::str($frame)), $this, $commonStrings->SAVE);
        }
    }
    public function save_2($imageComparisonResult, $frame) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $filePathStringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $filePathStringBuffer->append_1(\org\allbinary\input\automation\ImageOutputData::$SAVE_PATH);
        $filePathStringBuffer->append_1(\org\allbinary\logic\java\number\LongUtil::fillIn_1(\JN::toString_0($frame)));
        $filePathStringBuffer->append_1(self::$ROOT_NAME);
        $filePathStringBuffer1 = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $filePathStringBuffer1->append_1($filePathStringBuffer->toString_0());
        $filePathStringBuffer1->append_1('_1');
        $filePathStringBuffer1->append_1(\org\allbinary\logic\visual\media\MediaDataFactory::getInstance_0()->JPG->getExtension_0());
        $filePath1 = $filePathStringBuffer1->toString_0();
        $filePathStringBuffer2 = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $filePathStringBuffer2->append_1($filePathStringBuffer->toString_0());
        $filePathStringBuffer2->append_1('_2');
        $filePathStringBuffer2->append_1(\org\allbinary\logic\visual\media\MediaDataFactory::getInstance_0()->JPG->getExtension_0());
        $filePath2 = $filePathStringBuffer2->toString_0();
        $bufferedImageCacheables = \org\allbinary\media\image\comparison\ChangedPixelsUtil::generateBufferedImageChacheables_1($imageComparisonResult);
        $this->logUtil->putF_3(('Comparison Image File Path 1: ' . \JR::s($filePath1)), $this, $commonStrings->SAVE);
        $this->logUtil->putF_3(('Comparison Image File Path 2: ' . \JR::s($filePath2)), $this, $commonStrings->SAVE);
        $bufferedImageArray = \JR::newArray(2, null);
        $bufferedImageArray[0] = $bufferedImageCacheables[0]->getBufferedImage_0();
        $bufferedImageArray[1] = $bufferedImageCacheables[1]->getBufferedImage_0();
        $imagePersistanceUtil = \org\allbinary\media\image\ImagePersistanceUtil::getInstance_0();
        $imagePersistanceUtil->saveWithImageIO_2($filePath1, $bufferedImageArray[0]);
        $imagePersistanceUtil->saveWithImageIO_2($filePath2, $bufferedImageArray[1]);
    }
}

\org\allbinary\media\image\comparison\ComparisonImageInputOutput::jclinit();

