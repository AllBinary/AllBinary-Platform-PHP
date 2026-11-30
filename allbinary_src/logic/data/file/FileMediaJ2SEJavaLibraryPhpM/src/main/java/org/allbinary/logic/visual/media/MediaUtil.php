<?php
// Generated Code Do Not Modify
namespace org\allbinary\logic\visual\media;

class MediaUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public static $jci_MediaUtil = false;
    public static $instance = null;

    public static function jclinit() {
        if (self::$jci_MediaUtil) {
            return;
        }
        self::$jci_MediaUtil = true;
        self::$instance = (new \org\allbinary\logic\visual\media\MediaUtil())->jinit_MediaUtil_0();
    }

    public function initFields_MediaUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        return $this;
    }
    public static function getInstance_0() {
        return self::$instance;
    }
    public function jinit_MediaUtil_0() {
        $this->jinit_Object_0();
        $this->initFields_MediaUtil();
        return $this;
    }
    public function saveImageFile_6($originalImageFile, $newImageFileName, $category, $mediaData, $newWidth, $newHeight) {
        if ((($originalImageFile === null) || (!$originalImageFile->isFile_0()))) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Original Image File Does Not Exist.'));
        }
        $bufferedImage = \org\allbinary\logic\visual\media\ImageIOUtil::read_1($originalImageFile);
        if (($bufferedImage === null)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Unable to find ImageReader for this file.'));
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $hashMap = $this->getImageBufferPropertyHashMap_1($bufferedImage);
            $this->logUtil->putF_3(('Image Properties: ' . \JR::s($hashMap->toString_0())), $this, 'saveImageFile()');
        }
        $imageFile = \org\allbinary\logic\io\file\AbFile::createAbFile_1((\JR::s($category) . \JR::s($newImageFileName)));
        $imageFile->createNewFile_0();
        $imageUtil = \org\allbinary\media\image\ImageUtil::getInstance_0();
        $newBufferedImage = $imageUtil->createBufferedImageForSave_3($bufferedImage, $newWidth, $newHeight);
        $isWritten = \org\allbinary\logic\visual\media\ImageIOUtil::write_3($newBufferedImage, $mediaData->getName_0(), $imageFile);
        if ((!$isWritten)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Unable to write.'));
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->VIEW)) {
            $commonLabels = \org\allbinary\string\CommonLabels::getInstance_0();
            $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
            $stringBuffer->append_1('Get Path: ');
            $stringBuffer->append_1($originalImageFile->getPath_0());
            $stringBuffer->append_1("\nNewImageFileName: ");
            $stringBuffer->append_1($newImageFileName);
            $stringBuffer->append_1("\nCategory: ");
            $stringBuffer->append_1($category);
            $stringBuffer->append_1("\nSave File Type: ");
            $stringBuffer->append_1($mediaData->getName_0());
            $stringBuffer->append_1("\nNew")->append_1($commonLabels->WIDTH_LABEL);
            $stringBuffer->appendint_1($newWidth);
            $stringBuffer->append_1("\nNew")->append_1($commonLabels->HEIGHT_LABEL);
            $stringBuffer->appendint_1($newHeight);
            $stringBuffer->append_1("\nFile Length: ");
            $stringBuffer->appendlong_1($originalImageFile->length_0());
            $stringBuffer->append_1("\nNew File Length: ");
            $stringBuffer->appendlong_1($imageFile->length_0());
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'saveImageFile()');
        }
    }
    public static function getImageBufferPropertyHashMap_1($bufferedImage) {
        $hashMap = \org\allbinary\logic\StdUtil::getInstance_0()->createHashMap_0();
        $propertyStringArray = $bufferedImage->getPropertyNames_0();
        if (($propertyStringArray !== null)) {
            $index = 0;
            for (; ($index < \count($propertyStringArray)); $index = \JR::i32($index + 1)) {
                $propertyObject = $bufferedImage->getProperty_1($propertyStringArray[$index]);
                $hashMap->put_2($propertyStringArray[$index], \JV::toString_0($propertyObject));
            }
        }
        return $hashMap;
    }
}

\org\allbinary\logic\visual\media\MediaUtil::jclinit();

