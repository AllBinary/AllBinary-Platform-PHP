<?php
// Generated Code Do Not Modify
namespace org\allbinary\media\image\comparison\motion;

class MotionRectanglesImageInputOutput extends \java\lang\Object_ implements \org\allbinary\media\image\io\ImageIOInterface {
    public $logUtil = null;
    public $NUMBER_OF_IMAGES = 0;
    public static $jci_MotionRectanglesImageInputOutput = false;

    public static function jclinit() {
        if (self::$jci_MotionRectanglesImageInputOutput) {
            return;
        }
        self::$jci_MotionRectanglesImageInputOutput = true;
    }

    public function initFields_MotionRectanglesImageInputOutput() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->NUMBER_OF_IMAGES = 1;
        return $this;
    }
    public function jinit_MotionRectanglesImageInputOutput_0() {
        $this->jinit_Object_0();
        $this->initFields_MotionRectanglesImageInputOutput();
        return $this;
    }
    public function save_1($frame) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $motionRectanglesResultsFrameCacheable = (\org\allbinary\media\image\comparison\motion\AllMotionRectanglesResultsCacheSingleton::getInstance_0())->get_1($frame);
        if (($motionRectanglesResultsFrameCacheable !== null)) {
            $motionRectangles = $motionRectanglesResultsFrameCacheable->getMotionRectangles_0();
            $this->save_2($motionRectangles, $frame);
            $motionRectanglesResultsFrameCacheable = (\org\allbinary\media\image\comparison\motion\ConsolidatedMotionRectanglesResultsCacheSingleton::getInstance_0())->get_1($frame);
            $motionRectangles = $motionRectanglesResultsFrameCacheable->getMotionRectangles_0();
            $this->save_2($motionRectangles, $frame);
            $motionRectanglesResultsFrameCacheable = (\org\allbinary\media\image\comparison\motion\ConstrainedMotionRectanglesResultsCacheSingleton::getInstance_0())->get_1($frame);
            $motionRectangles = $motionRectanglesResultsFrameCacheable->getMotionRectangles_0();
            $this->save_2($motionRectangles, $frame);
        } else {
            $this->logUtil->putF_3(('No Motion Rectangle Results for Frame: ' . \JR::str($frame)), $this, $commonStrings->SAVE);
        }
    }
    public function save_2($motionRectangles, $frame) {
        $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
        $filePathStringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $filePathStringBuffer->append_1(\org\allbinary\input\automation\ImageOutputData::$SAVE_PATH);
        $filePathStringBuffer->append_1(\org\allbinary\logic\java\number\LongUtil::fillIn_1(\JN::toString_0($frame)));
        $filePathStringBuffer->append_1('_');
        $filePathStringBuffer->append_1($motionRectangles->getName_0());
        $filePathStringBuffer1 = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $filePathStringBuffer1->append_1($filePathStringBuffer->toString_0());
        $filePathStringBuffer1->append_1('_1');
        $filePathStringBuffer1->append_1(\org\allbinary\logic\visual\media\MediaDataFactory::getInstance_0()->JPG->getExtension_0());
        $filePathStringBuffer2 = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $filePathStringBuffer2->append_1($filePathStringBuffer->toString_0());
        $filePathStringBuffer2->append_1('_2');
        $filePathStringBuffer2->append_1(\org\allbinary\logic\visual\media\MediaDataFactory::getInstance_0()->JPG->getExtension_0());
        $filePathStringBuffer3 = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $filePathStringBuffer3->append_1($filePathStringBuffer->toString_0());
        $filePathStringBuffer3->append_1(\org\allbinary\logic\visual\media\MediaDataFactory::getInstance_0()->JPG->getExtension_0());
        $this->logUtil->putF_3(('Motion Image File Path 1: ' . \JR::s($filePathStringBuffer1->toString_0())), $this, $commonStrings->SAVE);
        $this->logUtil->putF_3(('Motion Image File Path 2: ' . \JR::s($filePathStringBuffer2->toString_0())), $this, $commonStrings->SAVE);
        $this->logUtil->putF_3(('Motion Image File Path 2: ' . \JR::s($filePathStringBuffer3->toString_0())), $this, $commonStrings->SAVE);
        $bufferedImageCacheables = \JR::newArray($this->NUMBER_OF_IMAGES, null);
        $imageComparisonInfo = $motionRectangles->getImageComparisonResult_0();
        $originalBufferedImage = $imageComparisonInfo->getBufferedImages_0()[0];
        $bufferedImageInfo = \org\allbinary\media\image\cache\BufferedImageInfoFactory::getInstance_3($imageComparisonInfo->imageWidth, $imageComparisonInfo->imageHeight, $originalBufferedImage->getType_0());
        $poolInterface = \org\allbinary\media\image\cache\BufferedImagePoolSingleton::getInstance_0();
        $index = 0;
        for (; ($index < $this->NUMBER_OF_IMAGES); $index = \JR::i32($index + 1)) {
            $bufferedImageCacheables[$index] = $poolInterface->remove_1($bufferedImageInfo);
        }
        $bufferedImageCacheables[0]->getBufferedImage_0()->setData_1($imageComparisonInfo->getBufferedImages_0()[1]->getData_0());
        if (($this->NUMBER_OF_IMAGES > 1)) {
            $bufferedImageCacheables[1]->getBufferedImage_0()->setData_1($imageComparisonInfo->getBufferedImages_0()[1]->getData_0());
        }
        $bufferedImageGraphicsArray = null;
        $bufferedImageGraphicsArray = \JR::newArray($this->NUMBER_OF_IMAGES, null);
        $index = 0;
        for (; ($index < $this->NUMBER_OF_IMAGES); $index = \JR::i32($index + 1)) {
            $bufferedImageGraphicsArray[$index] = $bufferedImageCacheables[$index]->getBufferedImage_0()->getGraphics_0();
        }
        $rectangelList = $motionRectangles->getVector_0();
        $size = $rectangelList->size_0();
        $index2 = 0;
        for (; ($index2 < $size); $index2 = \JR::i32($index2 + 1)) {
            $motionRectangle = $rectangelList->get_1($index2);
            $rectangle = $motionRectangle->getRectangle_0();
            $index = 0;
            for (; ($index < $this->NUMBER_OF_IMAGES); $index = \JR::i32($index + 1)) {
                $bufferedImageGraphicsArray[$index]->setColor_1(\org\allbinary\media\image\comparison\motion\Color::$ORANGE);
                $bufferedImageGraphicsArray[$index]->drawRect_4($rectangle->x, $rectangle->y, $rectangle->width, $rectangle->height);
            }
        }
        $imagePersistanceUtil = \org\allbinary\media\image\ImagePersistanceUtil::getInstance_0();
        if (($this->NUMBER_OF_IMAGES > 1)) {
            $imagePersistanceUtil->saveWithImageIO_2($filePathStringBuffer1->toString_0(), $bufferedImageCacheables[1]->getBufferedImage_0());
        }
        $imagePersistanceUtil->saveWithImageIO_2($filePathStringBuffer2->toString_0(), $bufferedImageCacheables[0]->getBufferedImage_0());
        if (($this->NUMBER_OF_IMAGES > 2)) {
            $imagePersistanceUtil->saveWithImageIO_2($filePathStringBuffer3->toString_0(), $bufferedImageCacheables[2]->getBufferedImage_0());
        }
    }
}

\org\allbinary\media\image\comparison\motion\MotionRectanglesImageInputOutput::jclinit();

