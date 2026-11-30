<?php
// Generated Code Do Not Modify
namespace views\admin\inventory;

class InventoryUploadMediaUtil extends \java\lang\Object_ {
    public $logUtil = null;
    public $mediaUtil = null;
    public $LARGEWIDTH = 0;
    public $LARGEHEIGHT = 0;
    public $MEDIUMWIDTH = 0;
    public $MEDIUMHEIGHT = 0;
    public $SMALLWIDTH = 0;
    public $SMALLHEIGHT = 0;
    public $SMALL = null;
    public $MEDIUM = null;
    public $LARGE = null;
    public $storeFrontInterface = null;
    public $itemInterface = null;
    public static $jci_InventoryUploadMediaUtil = false;

    public static function jclinit() {
        if (self::$jci_InventoryUploadMediaUtil) {
            return;
        }
        self::$jci_InventoryUploadMediaUtil = true;
    }

    public function initFields_InventoryUploadMediaUtil() {
        $this->logUtil = \org\allbinary\logic\communication\log\LogUtil::getInstance_0();
        $this->mediaUtil = \org\allbinary\logic\visual\media\MediaUtil::getInstance_0();
        $this->LARGEWIDTH = 1024;
        $this->LARGEHEIGHT = 1024;
        $this->MEDIUMWIDTH = 256;
        $this->MEDIUMHEIGHT = 256;
        $this->SMALLWIDTH = 128;
        $this->SMALLHEIGHT = 128;
        $this->SMALL = 'Small';
        $this->MEDIUM = 'Medium';
        $this->LARGE = 'Large';
        return $this;
    }
    public function jinit_InventoryUploadMediaUtil_2($storeFrontInterface, $itemInterface) {
        $this->jinit_Object_0();
        $this->initFields_InventoryUploadMediaUtil();
        $this->storeFrontInterface = $storeFrontInterface;
        $this->itemInterface = $itemInterface;
        return $this;
    }
    public function saveFiles_3($byteArray, $fileName, $mediaData) {
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
            $this->logUtil->putF_3(('Start FileName: ' . \JR::s($fileName)), $this, 'saveFiles()');
        }
        if (\org\allbinary\logic\string\StringValidationUtil::getInstance_0()->isEmpty_1($fileName)) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Image File Name Was Null'));
        }
        $fileUtil = \org\allbinary\logic\io\file\FileUtil::getInstance_0();
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1(\org\allbinary\globals\URLGLOBALS::getWebappPath_0());
        $stringBuffer->append_1($this->storeFrontInterface->getCurrentHostNamePath_0());
        $stringBuffer->append_1($this->itemInterface->getCategory_0());
        $fullPath = $stringBuffer->toString_0();
        $imageDirectoryFile = \org\allbinary\logic\io\file\AbFile::createAbFile_1($fullPath);
        if ((!$imageDirectoryFile->isDirectory_0())) {
            throw \JR::t((new \java\lang\Exception())->jinit_Exception_1('Unable to save file to non existant directory'));
        }
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1($fullPath);
        $stringBuffer->append_1($fileName);
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->EXTENSION_SEP);
        $stringBuffer->append_1($mediaData->getName_0());
        $originalImageFile = \org\allbinary\logic\io\file\AbFile::createAbFile_1($stringBuffer->toString_0());
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
            $this->logUtil->putF_3(('Saving Original Image: ' . \JR::str($originalImageFile)), $this, 'saveFiles()');
        }
        $originalImageFile->createNewFile_0();
        $fileUtil->write_2((new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1($byteArray), $originalImageFile);
        $uploadMedia = \org\allbinary\logic\communication\http\file\upload\media\UploadMediaSingleton::getInstance_0();
        $isMediaSupported = ($uploadMedia->isWriterSupported_1($mediaData->getName_0()) || $uploadMedia->isReaderSupported_1($mediaData->getName_0()));
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
            $stringBuffer->delete_2(0, $stringBuffer->length_0());
            $stringBuffer->append_1('Is Image Type: ');
            $stringBuffer->append_1($mediaData->getName_0());
            $stringBuffer->append_1(' supported: ');
            $stringBuffer->appendboolean_1($isMediaSupported);
            $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'saveFiles()');
        }
        $defaultMediaData = \org\allbinary\logic\visual\media\MediaData::getDefault_0();
        $this->setFileNames_1($fileName);
        if ($isMediaSupported) {
            $isMediaResizable = $uploadMedia->isWriterMedia_2($mediaData->getName_0(), \org\allbinary\logic\visual\media\MediaTypeData::getInstance_0()->RESIZABLE_MEDIA);
            if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
                $stringBuffer->delete_2(0, $stringBuffer->length_0());
                $stringBuffer->append_1('Is ');
                $stringBuffer->append_1($mediaData->toString_0());
                $stringBuffer->append_1(' Image Resize Supported:');
                $stringBuffer->appendboolean_1($uploadMedia->isSupported_1($mediaData->getName_0()));
                $stringBuffer->append_1(' WriterMedia: ');
                $stringBuffer->appendboolean_1($isMediaResizable);
                $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'saveFiles()');
            }
            if ($isMediaResizable) {
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
                    $this->logUtil->putF_3(('Saving Small Image: ' . \JR::s($this->itemInterface->getSmallImage_0())), $this, 'saveFiles()');
                }
                $this->mediaUtil->saveImageFile_6($originalImageFile, $this->itemInterface->getSmallImage_0(), $fullPath, $mediaData, $this->SMALLWIDTH, $this->SMALLHEIGHT);
                $this->mediaUtil->saveImageFile_6($originalImageFile, $this->itemInterface->getMediumImage_0(), $fullPath, $mediaData, $this->MEDIUMWIDTH, $this->MEDIUMHEIGHT);
                $this->mediaUtil->saveImageFile_6($originalImageFile, $this->itemInterface->getLargeImage_0(), $fullPath, $mediaData, $this->LARGEWIDTH, $this->LARGEHEIGHT);
            } else {
                $isConvertable = $mediaData->isConvertableTo_1($defaultMediaData);
                if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
                    $stringBuffer->delete_2(0, $stringBuffer->length_0());
                    $stringBuffer->append_1('Converting: ');
                    $stringBuffer->append_1($defaultMediaData->getName_0());
                    $stringBuffer->append_1(' into ');
                    $stringBuffer->append_1($mediaData->getName_0());
                    $stringBuffer->append_1(' if Convertable is it: ');
                    $stringBuffer->appendboolean_1($isConvertable);
                    $this->logUtil->putF_3($stringBuffer->toString_0(), $this, 'saveFiles()');
                }
                if ($isConvertable) {
                    if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
                        $this->logUtil->putF_3(('Saving Small Image: ' . \JR::s($this->itemInterface->getSmallImage_0())), $this, 'saveFiles()');
                    }
                    $this->mediaUtil->saveImageFile_6($originalImageFile, $this->itemInterface->getSmallImage_0(), $fullPath, $defaultMediaData, $this->SMALLWIDTH, $this->SMALLHEIGHT);
                    $this->mediaUtil->saveImageFile_6($originalImageFile, $this->itemInterface->getMediumImage_0(), $fullPath, $defaultMediaData, $this->MEDIUMWIDTH, $this->MEDIUMHEIGHT);
                    $this->mediaUtil->saveImageFile_6($originalImageFile, $this->itemInterface->getLargeImage_0(), $fullPath, $defaultMediaData, $this->LARGEWIDTH, $this->LARGEHEIGHT);
                } else {
                    $smallImageFile = \org\allbinary\logic\io\file\AbFile::createAbFile_1($this->itemInterface->getSmallImage_0());
                    $smallImageFile->createNewFile_0();
                    $fileUtil->write_2((new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1($byteArray), $smallImageFile);
                    $mediumImageFile = \org\allbinary\logic\io\file\AbFile::createAbFile_1($this->itemInterface->getMediumImage_0());
                    $smallImageFile->createNewFile_0();
                    $fileUtil->write_2((new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1($byteArray), $mediumImageFile);
                    $largeImageFile = \org\allbinary\logic\io\file\AbFile::createAbFile_1($this->itemInterface->getSmallImage_0());
                    $largeImageFile->createNewFile_0();
                    $fileUtil->write_2((new \java\io\ByteArrayInputStream())->jinit_ByteArrayInputStream_1($byteArray), $largeImageFile);
                }
            }
        }
        if (\JV::contains_1(\org\allbinary\logic\communication\log\config\type\LogConfigTypes::$LOGGING, \org\allbinary\logic\communication\log\config\type\LogConfigTypeFactory::getInstance_0()->CATEGORY)) {
            $commonStrings = \org\allbinary\string\CommonStrings::getInstance_0();
            $this->logUtil->putF_3($commonStrings->END, $this, 'saveFiles()');
        }
        return $this->itemInterface;
    }
    public function setFileNames_1($fileName) {
        $stringBuffer = (new \org\allbinary\logic\string\StringMaker())->jinit_StringMaker_0();
        $stringBuffer->append_1($this->itemInterface->getId_0());
        $stringBuffer->append_1(\org\allbinary\logic\io\path\AbPathData::getInstance_0()->EXTENSION_SEP);
        $stringBuffer->append_1(\org\allbinary\logic\visual\media\MediaData::getDefault_0()->getName_0());
        $END = $stringBuffer->toString_0();
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1($fileName);
        $stringBuffer->append_1($this->SMALL);
        $stringBuffer->append_1($END);
        $newImageFileName = $stringBuffer->toString_0();
        $this->itemInterface->setSmallImage_1($newImageFileName);
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1($fileName);
        $stringBuffer->append_1($this->MEDIUM);
        $stringBuffer->append_1($END);
        $newImageFileName = $stringBuffer->toString_0();
        $this->itemInterface->setMediumImage_1($newImageFileName);
        $stringBuffer->delete_2(0, $stringBuffer->length_0());
        $stringBuffer->append_1($fileName);
        $stringBuffer->append_1($this->LARGE);
        $stringBuffer->append_1($END);
        $newImageFileName = $stringBuffer->toString_0();
        $this->itemInterface->setLargeImage_1($newImageFileName);
    }
}

\views\admin\inventory\InventoryUploadMediaUtil::jclinit();

